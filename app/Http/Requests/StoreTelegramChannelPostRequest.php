<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTelegramChannelPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('socials', 'admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'channel_id' => ['required', 'integer', 'exists:channels,id'],
            'body' => ['required', 'string', 'max:4096'],
            'cta_url' => ['nullable', 'url:http,https', 'max:2048'],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['body', 'cta_url'])) {
                    return;
                }

                $message = trim(implode("\n\n", array_filter([$this->string('body')->toString(), $this->input('cta_url')])));

                if (mb_strlen($message) > 4096) {
                    $validator->errors()->add('body', 'The post and call-to-action URL together may not exceed 4096 characters.');
                }
            },
        ];
    }
}
