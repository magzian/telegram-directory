<?php

namespace App\Http\Controllers\Admin;

use App\Domain\ChannelOperations\ChannelRegisterWriter;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChannelRegisterRequest;
use App\Models\Category;
use App\Models\Channel;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ChannelRegisterController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Channels/Index', [
            'channels' => Channel::query()->with(['country:id,name', 'category:id,name'])->orderByDesc('updated_at')->get()
                ->map(fn (Channel $channel) => ['id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'status' => $channel->status, 'owner_type' => $channel->owner_type, 'country' => $channel->country?->name, 'category' => $channel->category?->name]),
        ]);
    }

    public function create(): Response
    {
        return $this->form();
    }

    public function store(ChannelRegisterRequest $request, ChannelRegisterWriter $writer): RedirectResponse
    {
        $writer->save($request->validated(), actor: $request->user());

        return to_route('admin.channels.index')->with('success', 'Channel created.');
    }

    public function edit(Channel $channel): Response
    {
        $channel->load(['links', 'telegramIntegrationReadiness', 'snapshots' => fn ($query) => $query->latest('observed_at')->limit(10)]);

        return $this->form($channel);
    }

    public function update(ChannelRegisterRequest $request, Channel $channel, ChannelRegisterWriter $writer): RedirectResponse
    {
        $writer->save($request->validated(), $channel, $request->user());

        return to_route('admin.channels.index')->with('success', 'Channel updated.');
    }

    private function form(?Channel $channel = null): Response
    {
        $primaryLink = $channel?->links->firstWhere('is_primary', true);

        return Inertia::render('Admin/Channels/Form', [
            'channel' => $channel ? [...$channel->only(['id', 'title', 'slug', 'summary', 'description', 'telegram_chat_id', 'username', 'country_id', 'category_id', 'locale', 'city', 'owner_type', 'status', 'is_featured', 'feature_order', 'featured_starts_at', 'featured_ends_at']), 'primary_url' => $primaryLink?->url, 'link_is_active' => $primaryLink?->is_active ?? true, 'readiness' => $channel->telegramIntegrationReadiness?->only(['source', 'status', 'reason_code', 'notes', 'reviewed_at']), 'snapshots' => $channel->snapshots->map->only(['subscriber_count', 'post_count', 'source', 'sync_status', 'observed_at']), 'collector_enabled' => config('services.directory.telegram_collection.enabled')] : null,
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
