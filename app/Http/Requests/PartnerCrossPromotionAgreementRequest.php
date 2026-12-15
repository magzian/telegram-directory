<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartnerCrossPromotionAgreementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('socials', 'moderator', 'admin') ?? false;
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
            'campaign_placement_id' => ['nullable', 'exists:campaign_placements,id'],
            'channel_invite_link_id' => ['nullable', 'exists:channel_invite_links,id'],
            'deliverables' => ['required', 'string', 'max:5000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['required', Rule::in(['draft', 'active', 'completed', 'cancelled'])],
            'owner_team' => ['required', Rule::in(['marketing', 'socials', 'partnerships'])],
            'proof_url' => ['nullable', 'url:http,https', 'max:2048'],
        ];
    }
}
