<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const props = defineProps({ summary: Object });
const page = usePage();
const canManage = ['socials', 'admin'].includes(page.props.auth.user.role);
const canModerate = ['moderator', 'admin'].includes(page.props.auth.user.role);
const cards = [
    { label: 'Live channels', value: props.summary.liveChannels, note: 'Visible in the directory', color: 'bg-[#dff0e8] text-[#0a5c48]' },
    { label: 'Active countries', value: props.summary.countries, note: 'Available launch markets', color: 'bg-[#e7effe] text-[#2858a8]' },
    { label: 'Join-link clicks', value: props.summary.joinClicks, note: 'Last 7 days · not joins', color: 'bg-[#fff1dd] text-[#9a5c13]' },
    { label: 'Open reports', value: props.summary.openReports, note: 'Need a moderator response', color: 'bg-[#fbe5e2] text-[#9a3b31]' },
];
</script>

<template>
    <Head title="Dashboard" />
    <AuthenticatedLayout>
        <template #header><div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><p class="text-sm font-semibold text-[#0a8a67]">Directory control centre</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-[#123d33]">Good to see you, {{ page.props.auth.user.name.split(' ')[0] }}.</h1><p class="mt-2 text-[#668177]">Monitor verified listings, trust work, and directory activity.</p></div><Link v-if="canManage" :href="route('admin.channels.create')" class="rounded-xl bg-[#0a5c48] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#074837]">+ Add channel</Link></div></template>
        <section class="py-7"><div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"><article v-for="card in cards" :key="card.label" class="rounded-2xl border border-[#dce5df] bg-[#fbfcfa] p-5 shadow-[0_10px_30px_rgba(18,61,51,0.04)]"><div class="flex items-start justify-between"><p class="text-sm font-semibold text-[#668177]">{{ card.label }}</p><span :class="card.color" class="grid h-9 w-9 place-items-center rounded-xl text-lg">●</span></div><p class="mt-5 text-3xl font-bold tracking-tight text-[#123d33]">{{ card.value }}</p><p class="mt-2 text-sm text-[#789287]">{{ card.note }}</p></article></div>
            <div class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]"><section class="rounded-2xl border border-[#dce5df] bg-[#fbfcfa] p-6 shadow-[0_10px_30px_rgba(18,61,51,0.04)]"><div class="flex items-center justify-between"><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-[#7f968d]">Quick actions</p><h2 class="mt-1 text-xl font-bold">Keep the directory healthy</h2></div><span class="rounded-full bg-[#e7f4df] px-3 py-1 text-xs font-bold text-[#0a5c48]">MVP operations</span></div><div class="mt-6 grid gap-3 sm:grid-cols-2"><Link v-if="canManage" :href="route('admin.channels.index')" class="rounded-xl border border-[#dce5df] p-4 transition hover:border-[#0a8a67] hover:bg-[#f3faf6]"><p class="font-bold">Channel register</p><p class="mt-1 text-sm text-[#718a80]">Create, import, or update listings.</p></Link><Link v-if="canManage" :href="route('admin.countries.index')" class="rounded-xl border border-[#dce5df] p-4 transition hover:border-[#0a8a67] hover:bg-[#f3faf6]"><p class="font-bold">Countries & content</p><p class="mt-1 text-sm text-[#718a80]">Maintain launch-market pages.</p></Link><Link :href="route('admin.operations.index')" class="rounded-xl border border-[#dce5df] p-4 transition hover:border-[#0a8a67] hover:bg-[#f3faf6]"><p class="font-bold">Operations view</p><p class="mt-1 text-sm text-[#718a80]">Review links and recent clicks.</p></Link><Link v-if="canModerate" :href="route('admin.moderation.index')" class="rounded-xl border border-[#dce5df] p-4 transition hover:border-[#0a8a67] hover:bg-[#f3faf6]"><p class="font-bold">Moderation queue</p><p class="mt-1 text-sm text-[#718a80]">Resolve reports and protect users.</p></Link></div></section><aside class="rounded-2xl bg-[#0a5c48] p-6 text-[#e8f6ee]"><p class="text-xs font-bold uppercase tracking-[0.16em] text-[#98c5b4]">Launch checklist</p><h2 class="mt-2 text-xl font-bold">Ready when the data is ready.</h2><ul class="mt-5 space-y-3 text-sm leading-6 text-[#cde4d9]"><li>• Import the reviewed channel register.</li><li>• Resolve link and moderation issues.</li><li>• Run <code class="rounded bg-white/10 px-1.5 py-0.5">directory:launch-readiness</code>.</li></ul><Link :href="route('admin.operations.index')" class="mt-6 inline-flex rounded-xl bg-[#e7f4df] px-4 py-2 text-sm font-bold text-[#0a5c48]">Open operations →</Link></aside></div></section>
    </AuthenticatedLayout>
</template>
