<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TelegramIntegrationReadinessRequest;
use App\Models\Channel;
use Illuminate\Http\RedirectResponse;

class TelegramIntegrationReadinessController extends Controller
{
    public function store(TelegramIntegrationReadinessRequest $request, Channel $channel): RedirectResponse
    {
        $channel->telegramIntegrationReadiness()->updateOrCreate([], [...$request->validated(), 'reviewed_at' => now()]);

        return to_route('admin.channels.edit', $channel)->with('success', 'Telegram integration readiness recorded.');
    }
}
