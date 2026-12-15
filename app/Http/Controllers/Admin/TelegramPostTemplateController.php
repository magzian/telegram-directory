<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTelegramPostTemplateRequest;
use App\Models\TelegramPostTemplate;
use Illuminate\Http\RedirectResponse;

class TelegramPostTemplateController extends Controller
{
    public function store(StoreTelegramPostTemplateRequest $request): RedirectResponse
    {
        $media = $request->file('media');

        TelegramPostTemplate::query()->create([
            ...$request->safe()->only(['name', 'body', 'cta_url', 'button_label']),
            'author_id' => $request->user()->id,
            'media_path' => $media?->store('telegram-posting/templates', 'local'),
            'media_type' => $media?->getMimeType(),
            'media_name' => $media?->getClientOriginalName(),
        ]);

        return to_route('admin.telegram-posts.index')->with('success', 'Telegram template saved as a draft.');
    }

    public function approve(TelegramPostTemplate $telegramPostTemplate): RedirectResponse
    {
        $telegramPostTemplate->update(['status' => 'approved', 'approved_by' => request()->user()->id, 'reviewed_at' => now()]);

        return to_route('admin.telegram-posts.index')->with('success', 'Telegram template approved for campaigns.');
    }
}
