<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeaturedPlacementRequest extends FormRequest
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
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'channel_id' => ['required', 'exists:channels,id'],
            'featured_starts_at' => ['required', 'date'],
            'featured_ends_at' => ['required', 'date', 'after:featured_starts_at'],
            'feature_order' => ['nullable', 'integer', 'min:1', 'max:9999'],
        ];
    }
}
