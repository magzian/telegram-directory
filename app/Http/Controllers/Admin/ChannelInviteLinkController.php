<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChannelInviteLinkRequest;
use App\Models\Channel;
use App\Models\ChannelInviteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ChannelInviteLinkController extends Controller
{
    public function index(Channel $channel): Response
    {
        return Inertia::render('Admin/Channels/InviteLinks', [
            'channel' => $channel->only(['id', 'title', 'slug']),
            'inviteLinks' => $channel->inviteLinks()->latest()->get()->map->only(['id', 'code', 'url', 'source', 'campaign', 'is_active', 'is_default', 'starts_at', 'ends_at', 'verified_at', 'notes']),
        ]);
    }

    public function store(ChannelInviteLinkRequest $request, Channel $channel): RedirectResponse
    {
        $this->persist($request->validated(), $channel);

        return to_route('admin.channels.invite-links.index', $channel)->with('success', 'Tracked invite link registered.');
    }

    public function update(ChannelInviteLinkRequest $request, Channel $channel, ChannelInviteLink $inviteLink): RedirectResponse
    {
        $this->persist($request->validated(), $channel, $inviteLink);

        return to_route('admin.channels.invite-links.index', $channel)->with('success', 'Tracked invite link updated.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function persist(array $attributes, Channel $channel, ?ChannelInviteLink $inviteLink = null): void
    {
        DB::transaction(function () use ($attributes, $channel, $inviteLink): void {
            if ($attributes['is_default']) {
                $channel->inviteLinks()->where('is_default', true)->when($inviteLink, fn ($query) => $query->where('id', '!=', $inviteLink->id))->update(['is_default' => false]);
            }

            $attributes['verified_at'] = now();

            if ($inviteLink === null) {
                $attributes['code'] = Str::lower(Str::random(16));
                $channel->inviteLinks()->create($attributes);

                return;
            }

            $inviteLink->update($attributes);
        });
    }
}
