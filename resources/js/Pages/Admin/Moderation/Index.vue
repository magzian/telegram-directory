<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps({ reports: Array });
const activeReport = ref(null);
const form = useForm({ outcome: 'resolved', resolution: '' });
const open = (report) => { activeReport.value = report; form.reset(); };
const resolve = () => form.patch(route('admin.moderation.resolve', activeReport.value.id), { preserveScroll: true, onSuccess: () => { activeReport.value = null; form.reset(); } });
</script>

<template>
    <Head title="Moderation queue" />
    <AuthenticatedLayout><template #header><h2 class="text-xl font-semibold text-gray-800">Moderation queue</h2></template><main class="py-8"><div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"><div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><div v-for="report in reports" :key="report.id" class="border-b p-5 last:border-0"><div class="flex items-start justify-between gap-5"><div><p class="text-xs font-semibold uppercase tracking-wide text-red-700">{{ report.reason_category.replace('_', ' ') }}</p><h3 class="mt-1 font-semibold text-gray-900">{{ report.channel?.title ?? 'Removed channel' }}</h3><p class="mt-2 whitespace-pre-wrap text-sm text-gray-700">{{ report.details || 'No additional details supplied.' }}</p><p class="mt-2 text-xs text-gray-500">Reported {{ new Date(report.created_at).toLocaleString() }} · {{ report.status }}</p><p v-if="report.resolution" class="mt-2 text-sm text-gray-600"><strong>Resolution:</strong> {{ report.resolution }}</p></div><button v-if="report.status === 'open'" class="rounded border border-indigo-600 px-3 py-2 text-sm font-semibold text-indigo-600" @click="open(report)">Review</button></div><form v-if="activeReport?.id === report.id" class="mt-4 rounded bg-gray-50 p-4" @submit.prevent="resolve"><label class="block text-sm font-medium">Outcome<select v-model="form.outcome" class="mt-1 block w-full rounded border-gray-300"><option value="resolved">Resolve report</option><option value="dismissed">Dismiss report</option><option value="suspend_listing">Suspend channel and resolve</option></select></label><label class="mt-3 block text-sm font-medium">Resolution note<textarea v-model="form.resolution" rows="3" class="mt-1 block w-full rounded border-gray-300" required /></label><div class="mt-3 flex justify-end gap-3"><button type="button" class="text-sm" @click="activeReport = null">Cancel</button><button :disabled="form.processing" class="rounded bg-indigo-600 px-3 py-2 text-sm font-semibold text-white">Save resolution</button></div></form></div><p v-if="!reports.length" class="p-6 text-gray-500">No reports need review.</p></div></div></main></AuthenticatedLayout>
</template>
