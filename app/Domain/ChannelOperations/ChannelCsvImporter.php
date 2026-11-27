<?php

namespace App\Domain\ChannelOperations;

use App\Models\Category;
use App\Models\Channel;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use SplFileObject;

class ChannelCsvImporter
{
    private const HEADERS = [
        'title', 'slug', 'summary', 'description', 'telegram_chat_id', 'username',
        'country_iso_code', 'category_slug', 'locale', 'city', 'owner_type', 'status',
        'is_featured', 'feature_order', 'primary_url', 'link_is_active',
    ];

    public function __construct(private ChannelRegisterWriter $writer) {}

    public function import(UploadedFile $file, bool $dryRun = false, ?User $actor = null): array
    {
        $rows = $this->readRows($file->getRealPath());
        $validatedRows = [];
        $errors = [];

        foreach ($rows as $rowNumber => $row) {
            try {
                $validatedRows[] = $this->validatedAttributes($row, $actor);
            } catch (ValidationException $exception) {
                foreach ($exception->errors() as $messages) {
                    $errors[] = "Row {$rowNumber}: ".implode(' ', $messages);
                }
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['csv' => array_slice($errors, 0, 20)]);
        }

        if (! $dryRun) {
            DB::transaction(function () use ($validatedRows, $actor): void {
                foreach ($validatedRows as $attributes) {
                    $this->writer->save($attributes, Channel::query()->where('slug', $attributes['slug'])->first(), $actor);
                }
            });
        }

        return ['rows' => count($validatedRows), 'dry_run' => $dryRun];
    }

    public static function headers(): array
    {
        return self::HEADERS;
    }

    private function readRows(string $path): array
    {
        $csv = new SplFileObject($path);
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);
        $headers = $csv->fgetcsv();

        if ($headers === false || $this->normaliseHeaders($headers) !== self::HEADERS) {
            throw ValidationException::withMessages([
                'csv' => ['Use the downloaded template and keep its column headers unchanged.'],
            ]);
        }

        $rows = [];
        foreach ($csv as $index => $values) {
            if ($index === 0 || $values === [null] || $values === false) {
                continue;
            }

            $rows[$index + 1] = array_combine(self::HEADERS, array_pad($values, count(self::HEADERS), null));
        }

        if ($rows === []) {
            throw ValidationException::withMessages(['csv' => ['The CSV has no channel rows.']]);
        }

        return $rows;
    }

    private function validatedAttributes(array $row, ?User $actor): array
    {
        $row = array_map(fn ($value) => is_string($value) ? trim($value) : $value, $row);
        $country = Country::query()->where('iso_code', strtoupper((string) $row['country_iso_code']))->first();
        $category = filled($row['category_slug'])
            ? Category::query()->where('slug', $row['category_slug'])->where('is_active', true)->first()
            : null;
        $existing = Channel::query()->where('slug', $row['slug'])->first();

        $attributes = [
            'title' => $row['title'], 'slug' => $row['slug'], 'summary' => $row['summary'],
            'description' => $this->nullable($row['description']), 'telegram_chat_id' => $this->nullable($row['telegram_chat_id']),
            'username' => $this->nullable($row['username']), 'country_id' => $country?->id,
            'category_id' => $category?->id, 'locale' => $row['locale'], 'city' => $this->nullable($row['city']),
            'owner_type' => $row['owner_type'], 'status' => $row['status'],
            'is_featured' => $this->boolean($row['is_featured']), 'feature_order' => $this->nullable($row['feature_order']),
            'primary_url' => $this->nullable($row['primary_url']), 'link_is_active' => $this->boolean($row['link_is_active']),
        ];

        $validator = Validator::make($attributes, [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('channels', 'slug')->ignore($existing)],
            'summary' => ['required', 'string', 'max:1000'], 'description' => ['nullable', 'string', 'max:10000'],
            'telegram_chat_id' => ['nullable', 'string', 'max:255', Rule::unique('channels', 'telegram_chat_id')->ignore($existing)],
            'username' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('channels', 'username')->ignore($existing)],
            'country_id' => ['required', 'exists:countries,id'], 'category_id' => ['nullable', 'exists:categories,id'],
            'locale' => ['required', 'string', 'max:10'], 'city' => ['nullable', 'string', 'max:255'],
            'owner_type' => ['required', Rule::in(['exotic', 'partner'])],
            'status' => ['required', Rule::in(['draft', 'pending_verification', 'live', 'inactive', 'unavailable', 'suspended', 'archived'])],
            'is_featured' => ['boolean'], 'feature_order' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'primary_url' => ['nullable', 'url:http,https', 'max:2048'], 'link_is_active' => ['boolean'],
        ]);

        if (! $country) {
            $validator->errors()->add('country_iso_code', 'Use an existing country ISO code.');
        }

        if (filled($row['category_slug']) && ! $category) {
            $validator->errors()->add('category_slug', 'Use an existing active category slug.');
        }

        $alreadyApprovedPartner = $existing?->owner_type === 'partner' && $existing->status === 'live';
        if ($attributes['owner_type'] === 'partner' && $attributes['status'] === 'live' && ! $alreadyApprovedPartner) {
            $validator->errors()->add('status', 'Partner listings must be imported as pending_verification before moderation.');
        }

        return $validator->validate();
    }

    private function normaliseHeaders(array $headers): array
    {
        return array_map(fn ($header) => strtolower(trim(ltrim((string) $header, "\xEF\xBB\xBF"))), $headers);
    }

    private function nullable(mixed $value): mixed
    {
        return blank($value) ? null : $value;
    }

    private function boolean(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
    }
}
