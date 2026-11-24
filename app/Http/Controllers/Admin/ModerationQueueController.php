<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModerationReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ModerationQueueController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Moderation/Index', [
            'reports' => ModerationReport::query()->with('channel:id,title,slug,status')->latest()->get()
                ->map(fn (ModerationReport $report) => ['id' => $report->id, 'reason_category' => $report->reason_category, 'details' => $report->details, 'status' => $report->status, 'resolution' => $report->resolution, 'created_at' => $report->created_at->toIso8601String(), 'channel' => $report->channel ? $report->channel->only(['title', 'slug', 'status']) : null]),
        ]);
    }

    public function resolve(Request $request, ModerationReport $report): RedirectResponse
    {
        $data = $request->validate([
            'outcome' => ['required', Rule::in(['resolved', 'dismissed', 'suspend_listing'])],
            'resolution' => ['required', 'string', 'max:2000'],
        ]);

        $report->update([
            'reviewer_id' => $request->user()->id,
            'status' => $data['outcome'] === 'dismissed' ? 'dismissed' : 'resolved',
            'resolution' => $data['resolution'],
            'resolved_at' => now(),
        ]);

        if ($data['outcome'] === 'suspend_listing' && $report->channel) {
            $report->channel->update(['status' => 'suspended']);
        }

        return back()->with('success', 'Report resolution recorded.');
    }
}
