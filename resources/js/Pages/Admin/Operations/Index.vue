<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ summary: Object, linkIssues: Array, syncIssues: Array, operationAlerts: Array, growthSignals: Array, recentClicks: Array });
</script>

<template>
    <Head title="Directory operations" />
    <AuthenticatedLayout>
        <template #header><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">Directory operations</h2><Link :href="route('admin.campaign-placements.index')" class="text-sm font-semibold text-indigo-600">Campaign placements</Link></div></template>
        <main class="py-8">
            <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">
                <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Open reports</p><p class="mt-2 text-3xl font-bold text-gray-900">{{ summary.open_reports }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Partner reviews waiting</p><p class="mt-2 text-3xl font-bold text-gray-900">{{ summary.pending_partners }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Live-link issues</p><p class="mt-2 text-3xl font-bold text-red-700">{{ summary.link_issues }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Sync issues</p><p class="mt-2 text-3xl font-bold text-amber-700">{{ summary.sync_issues }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Open data alerts</p><p class="mt-2 text-3xl font-bold text-amber-700">{{ summary.open_alerts }}</p></div>
                </section>

                <section class="rounded-lg bg-white shadow-sm">
                    <div class="border-b p-5"><h3 class="font-semibold text-gray-900">Operational data alerts</h3><p class="mt-1 text-sm text-gray-500">Automatically tracked sync failures and stale metric snapshots. Alerts resolve when the condition clears.</p></div>
                    <ul v-if="operationAlerts.length" class="divide-y"><li v-for="alert in operationAlerts" :key="alert.id" class="flex flex-wrap items-center justify-between gap-3 p-5"><div><p class="font-medium text-gray-900">{{ alert.channel?.title ?? 'Removed channel' }}</p><p class="text-sm text-gray-500">{{ alert.message }} · {{ new Date(alert.detected_at).toLocaleString() }}</p></div><span :class="alert.severity === 'critical' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700'" class="rounded-full px-3 py-1 text-xs font-semibold capitalize">{{ alert.severity }}</span></li></ul>
                    <p v-else class="p-5 text-sm text-gray-500">No open operational data alerts.</p>
                </section>

                <section class="rounded-lg bg-white shadow-sm">
                    <div class="border-b p-5"><h3 class="font-semibold text-gray-900">Internal subscriber-growth signals</h3><p class="mt-1 text-sm text-gray-500">Derived only from successful aggregate snapshots with a matching baseline. These are not public rankings.</p></div>
                    <table v-if="growthSignals.length" class="min-w-full text-sm"><thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-5 py-3">Channel</th><th class="px-5 py-3 text-right">Current subscribers</th><th class="px-5 py-3 text-right">7-day change</th><th class="px-5 py-3 text-right">30-day change</th></tr></thead><tbody class="divide-y"><tr v-for="signal in growthSignals" :key="signal.id"><td class="px-5 py-4 font-medium text-gray-900">{{ signal.title }}</td><td class="px-5 py-4 text-right text-gray-700">{{ signal.current_subscribers.toLocaleString() }}</td><td class="px-5 py-4 text-right text-gray-700">{{ signal.growth_7d ? `${signal.growth_7d.subscriber_delta >= 0 ? '+' : ''}${signal.growth_7d.subscriber_delta.toLocaleString()} (${signal.growth_7d.percent === null ? '—' : `${signal.growth_7d.percent}%`})` : 'Insufficient history' }}</td><td class="px-5 py-4 text-right text-gray-700">{{ signal.growth_30d ? `${signal.growth_30d.subscriber_delta >= 0 ? '+' : ''}${signal.growth_30d.subscriber_delta.toLocaleString()} (${signal.growth_30d.percent === null ? '—' : `${signal.growth_30d.percent}%`})` : 'Insufficient history' }}</td></tr></tbody></table>
                    <p v-else class="p-5 text-sm text-gray-500">No channels have enough successful snapshot history for a growth signal.</p>
                </section>

                <section class="rounded-lg bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b p-5"><h3 class="font-semibold text-gray-900">Live channel link health</h3><Link :href="route('admin.channels.index')" class="text-sm font-semibold text-indigo-600">Open register</Link></div>
                    <ul v-if="linkIssues.length" class="divide-y"><li v-for="channel in linkIssues" :key="channel.id" class="flex items-center justify-between p-5"><div><p class="font-medium text-gray-900">{{ channel.title }}</p><p class="text-sm text-gray-500">/{{ channel.slug }}</p></div><span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold capitalize text-red-700">{{ channel.state }}</span></li></ul>
                    <p v-else class="p-5 text-sm text-gray-500">Every live listing has an active, unexpired primary link.</p>
                </section>

                <section class="rounded-lg bg-white shadow-sm">
                    <div class="border-b p-5"><h3 class="font-semibold text-gray-900">Channel data sync health</h3><p class="mt-1 text-sm text-gray-500">Collector availability and permission gaps are shown here once data collection is configured.</p></div>
                    <ul v-if="syncIssues.length" class="divide-y"><li v-for="run in syncIssues" :key="run.id" class="flex items-center justify-between p-5"><div><p class="font-medium text-gray-900">{{ run.title }}</p><p class="text-sm text-gray-500">{{ run.source }} · {{ run.error_code || 'No error code supplied' }}</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold capitalize text-amber-700">{{ run.status }}</span></li></ul>
                    <p v-else class="p-5 text-sm text-gray-500">No channel data sync issues have been recorded.</p>
                </section>

                <section class="rounded-lg bg-white shadow-sm">
                    <div class="border-b p-5"><h3 class="font-semibold text-gray-900">Join-link clicks, last 7 days</h3><p class="mt-1 text-sm text-gray-500">Clicks are outbound attempts, not confirmed Telegram joins.</p></div>
                    <table v-if="recentClicks.length" class="min-w-full text-sm"><thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-5 py-3">Channel</th><th class="px-5 py-3">Country</th><th class="px-5 py-3 text-right">Clicks</th></tr></thead><tbody class="divide-y"><tr v-for="event in recentClicks" :key="`${event.channel?.slug}-${event.country}`"><td class="px-5 py-4 font-medium text-gray-900">{{ event.channel?.title ?? 'Removed channel' }}</td><td class="px-5 py-4 text-gray-700">{{ event.country ?? 'Unknown' }}</td><td class="px-5 py-4 text-right font-semibold text-gray-900">{{ event.clicks }}</td></tr></tbody></table>
                    <p v-else class="p-5 text-sm text-gray-500">No join-link clicks have been recorded in the last seven days.</p>
                </section>
            </div>
        </main>
    </AuthenticatedLayout>
</template>
