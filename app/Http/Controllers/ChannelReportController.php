<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\ModerationReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChannelReportController extends Controller
{
    public function store(Request $request, Channel $channel): RedirectResponse
    {
        $data = $request->validate(['reason_category' => ['required', 'in:broken_link,illegal_content,scam,other'], 'details' => ['nullable', 'string', 'max:2000']]);
        ModerationReport::create([...$data, 'channel_id' => $channel->id]);

        return back()->with('success', 'Thank you. Your report has been sent for review.');
    }
}
