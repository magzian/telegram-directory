<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChannelMetricSnapshotRequest extends FormRequest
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
            'subscriber_count' => ['nullable', 'integer', 'min:0'],
            'post_count' => ['nullable', 'integer', 'min:0'],
            'source' => ['required', 'string', 'max:100'],
            'sync_status' => ['required', 'in:success,unavailable,failed'],
        ];
    }
}
