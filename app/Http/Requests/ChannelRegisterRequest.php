<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ChannelRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('socials', 'admin') ?? false;
    }

    public function rules(): array
    {
        $channel = $this->route('channel');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('channels', 'slug')->ignore($channel)],
            'summary' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'telegram_chat_id' => ['nullable', 'string', 'max:255', Rule::unique('channels', 'telegram_chat_id')->ignore($channel)],
            'username' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('channels', 'username')->ignore($channel)],
            'country_id' => ['required', 'exists:countries,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'locale' => ['required', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:255'],
            'owner_type' => ['required', Rule::in(['exotic', 'partner'])],
            'status' => ['required', Rule::in(['draft', 'pending_verification', 'live', 'inactive', 'unavailable', 'suspended', 'archived'])],
            'is_featured' => ['boolean'],
            'feature_order' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'featured_starts_at' => ['nullable', 'date'],
            'featured_ends_at' => ['nullable', 'date', 'after:featured_starts_at'],
            'primary_url' => ['nullable', 'url:http,https', 'max:2048'],
            'link_is_active' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $channel = $this->route('channel');
            $alreadyApprovedPartner = $channel?->owner_type === 'partner' && $channel->status === 'live';

            if ($this->input('owner_type') === 'partner' && $this->input('status') === 'live' && ! $alreadyApprovedPartner) {
                $validator->errors()->add('status', 'Partner listings must be approved from the partner review queue before publishing.');
            }

            if ($this->input('owner_type') === 'partner' && $this->boolean('is_featured') && (blank($this->input('featured_starts_at')) || blank($this->input('featured_ends_at')))) {
                $validator->errors()->add('featured_starts_at', 'Partner featured placements require a start and end date.');
            }
        });
    }
}
