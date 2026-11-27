<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('socials', 'admin') ?? false;
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('categories', 'slug')->ignore($category)],
            'is_active' => ['boolean'],
        ];
    }
}
