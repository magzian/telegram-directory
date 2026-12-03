<?php

namespace App\Console\Commands;

use App\Models\Channel;
use App\Models\DirectoryOperationAlert;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('directory:check-operational-alerts {--stale-after=24 : Maximum permitted age, in hours, of a recorded metric snapshot}')]
#[Description('Open and resolve operational alerts for channel sync health and stale metric data')]
class CheckDirectoryOperationalAlerts extends Command
{
    public function handle(): int
    {
        $staleAfterHours = max(1, (int) $this->option('stale-after'));
        $openFingerprints = [];

        Channel::query()->with('latestSyncRun')->each(function (Channel $channel) use (&$openFingerprints): void {
            $syncRun = $channel->latestSyncRun;

            if ($syncRun === null || $syncRun->status === 'success') {
                return;
            }

            $openFingerprints[] = $this->openAlert(
                channel: $channel,
                type: 'channel_sync',
                severity: $syncRun->status === 'failed' ? 'critical' : 'warning',
                message: "Channel metric sync is {$syncRun->status}.",
                context: ['source' => $syncRun->source, 'status' => $syncRun->status, 'error_code' => $syncRun->error_code],
            );
        });

        $staleBefore = now()->subHours($staleAfterHours);

        Channel::query()->with('latestMetricSnapshot')->has('snapshots')->each(function (Channel $channel) use (&$openFingerprints, $staleAfterHours, $staleBefore): void {
            $snapshot = $channel->latestMetricSnapshot;

            if ($snapshot === null || $snapshot->observed_at->gte($staleBefore)) {
                return;
            }

            $openFingerprints[] = $this->openAlert(
                channel: $channel,
                type: 'stale_metric_snapshot',
                severity: 'warning',
                message: 'The latest channel metric snapshot is stale.',
                context: ['observed_at' => $snapshot->observed_at->toIso8601String(), 'stale_after_hours' => $staleAfterHours],
            );
        });

        $resolved = DirectoryOperationAlert::query()
            ->where('status', 'open')
            ->whereIn('type', ['channel_sync', 'stale_metric_snapshot'])
            ->when($openFingerprints !== [], fn ($query) => $query->whereNotIn('fingerprint', $openFingerprints))
            ->update(['status' => 'resolved', 'resolved_at' => now()]);

        $this->info('Operational alert check complete: '.count($openFingerprints)." open, {$resolved} resolved.");

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function openAlert(Channel $channel, string $type, string $severity, string $message, array $context): string
    {
        $fingerprint = "{$type}:{$channel->id}";

        DirectoryOperationAlert::query()->updateOrCreate(
            ['fingerprint' => $fingerprint],
            ['channel_id' => $channel->id, 'type' => $type, 'severity' => $severity, 'message' => $message, 'context' => $context, 'status' => 'open', 'detected_at' => now(), 'resolved_at' => null],
        );

        return $fingerprint;
    }
}
