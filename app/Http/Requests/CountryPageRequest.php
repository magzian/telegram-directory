<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CountryPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('socials', 'admin') ?? false;
    }

    public function rules(): array
    {
        $country = $this->route('country');

        return [
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['required', 'string', 'size:2', 'alpha', Rule::unique('countries', 'iso_code')->ignore($country)],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('countries', 'slug')->ignore($country)],
            'default_locale' => ['required', 'string', 'max:10'],
            'seo_state' => ['required', Rule::in(['draft', 'published'])],
            'is_active' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'intro' => [Rule::requiredIf($this->input('seo_state') === 'published'), 'nullable', 'string', 'max:10000'],
        ];
    }
}
