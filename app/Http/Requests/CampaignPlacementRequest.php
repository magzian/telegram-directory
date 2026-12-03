<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CampaignPlacementRequest extends FormRequest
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
            'country_id' => ['required', 'exists:countries,id'],
            'name' => ['required', 'string', 'max:100', Rule::unique('campaign_placements', 'name')->ignore($this->route('campaignPlacement'))],
            'destination_url' => ['required', 'url:http,https', 'max:2048'],
            'utm_source' => ['required', 'alpha_dash', 'max:100'],
            'utm_medium' => ['required', 'alpha_dash', 'max:100'],
            'utm_campaign' => ['required', 'alpha_dash', 'max:100'],
            'utm_content' => ['required', 'alpha_dash', 'max:100'],
            'placement' => ['required', 'alpha_dash', 'max:100'],
            'owner_team' => ['required', Rule::in(['marketing', 'socials', 'partnerships'])],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'validation_status' => ['required', Rule::in(['pending', 'verified', 'failed'])],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->boolean('is_active') && $this->input('validation_status') !== 'verified') {
                $validator->errors()->add('is_active', 'Only a verified UTM configuration can be active.');
            }
        });
    }
}
