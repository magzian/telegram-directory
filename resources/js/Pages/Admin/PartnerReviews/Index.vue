<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';

defineProps({ channels: Array });
const page = usePage();
const review = (channel, outcome) => router.patch(route('admin.partner-reviews.review', channel.id), { outcome }, { preserveScroll: true });
</script>

<template>
    <Head title="Partner listing review" />
    <AuthenticatedLayout><template #header><h2 class="text-xl font-semibold text-gray-800">Partner listing review</h2></template><main class="py-8"><div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8"><p v-if="page.props.flash?.success" class="mb-4 rounded bg-green-50 p-3 text-sm text-green-800">{{ page.props.flash.success }}</p><section class="space-y-4"><article v-for="channel in channels" :key="channel.id" class="rounded-lg bg-white p-6 shadow-sm"><div class="flex flex-col justify-between gap-4 sm:flex-row"><div><p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Pending partner listing</p><h3 class="mt-1 text-lg font-semibold text-gray-900">{{ channel.title }}</h3><p class="mt-2 text-sm text-gray-700">{{ channel.summary }}</p><p class="mt-3 text-sm text-gray-500">{{ channel.country }}<span v-if="channel.category"> · {{ channel.category }}</span></p><p class="mt-1 text-sm" :class="channel.link_is_active ? 'text-green-700' : 'text-red-700'">{{ channel.primary_url || 'No primary link provided' }}{{ channel.primary_url ? (channel.link_is_active ? ' · active' : ' · inactive') : '' }}</p></div><div class="flex shrink-0 items-start gap-3"><button class="rounded border border-red-600 px-4 py-2 text-sm font-semibold text-red-700" @click="review(channel, 'rejected')">Reject</button><button class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white" @click="review(channel, 'approved')">Approve and publish</button></div></div></article><p v-if="!channels.length" class="rounded-lg bg-white p-6 text-gray-500 shadow-sm">No partner listings are waiting for review.</p></section></div></main></AuthenticatedLayout>
</template>
