<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTelegramPostTemplateRequest extends FormRequest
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
            'body' => ['required', 'string', 'max:4096'],
            'cta_url' => ['nullable', 'url:http,https', 'max:2048'],
            'button_label' => ['nullable', 'string', 'max:64', 'required_with:cta_url'],
            'media' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,application/pdf', 'max:51200'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->hasFile('media') && mb_strlen($this->string('body')->toString()) > 1024) {
                $validator->errors()->add('body', 'Posts with media may use at most 1024 caption characters.');
            }
        }];
    }
}
