<?php

namespace App\Http\Controllers\Admin;

use App\Domain\ChannelOperations\ChannelCsvImporter;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChannelImportController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Admin/Channels/Import');
    }

    public function store(Request $request, ChannelCsvImporter $importer): RedirectResponse
    {
        $validated = $request->validate([
            'csv' => ['required', 'file', 'extensions:csv', 'max:2048'],
            'dry_run' => ['nullable', 'boolean'],
        ]);
        $result = $importer->import($validated['csv'], $request->boolean('dry_run'), $request->user());
        $action = $result['dry_run'] ? 'validated' : 'imported';

        return to_route('admin.channels.import.create')->with('success', "{$result['rows']} channel rows {$action} successfully.");
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ChannelCsvImporter::headers());
            fputcsv($output, ['Exotic Nigeria', 'exotic-nigeria', 'Official Nigerian community.', '', '', 'exoticnigeria', 'NG', 'community', 'en', '', 'exotic', 'live', 'true', '1', 'https://t.me/exoticnigeria', 'true']);
            fclose($output);
        }, 'channel-register-template.csv', ['Content-Type' => 'text/csv']);
    }
}
