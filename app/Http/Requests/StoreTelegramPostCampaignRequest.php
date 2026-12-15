<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTelegramPostCampaignRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'template_ids' => ['required', 'array', 'min:1'],
            'template_ids.*' => ['integer', 'distinct', 'exists:telegram_post_templates,id'],
            'channel_ids' => ['required', 'array', 'min:1'],
            'channel_ids.*' => ['integer', 'distinct', 'exists:channels,id'],
            'interval_minutes' => ['required', 'integer', 'min:15', 'max:10080'],
            'starts_at' => ['required', 'date', 'after_or_equal:now'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ];
    }
}
