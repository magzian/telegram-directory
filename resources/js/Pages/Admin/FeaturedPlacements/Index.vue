<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ eligibleChannels: Array, placements: Array });
const form = useForm({ channel_id: '', featured_starts_at: '', featured_ends_at: '', feature_order: '' });
const submit = () => form.post(route('admin.featured-placements.store'), { onSuccess: () => form.reset() });
</script>

<template>
    <Head title="Featured placements" />
    <AuthenticatedLayout>
        <template #header><h2 class="text-xl font-semibold text-gray-800">Featured partner placements</h2></template>
        <main class="py-8"><div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8"><section class="rounded-lg bg-white p-6 shadow-sm"><h3 class="font-semibold text-gray-900">Schedule featured placement</h3><p class="mt-1 text-sm text-gray-600">Featured partner exposure is time-limited and clearly separate from editorial popularity.</p><form class="mt-5 grid gap-4 sm:grid-cols-2" @submit.prevent="submit"><label>Live approved partner channel<select v-model="form.channel_id" required class="mt-1 block w-full rounded border-gray-300"><option value="">Select channel</option><option v-for="channel in eligibleChannels" :key="channel.id" :value="channel.id">{{ channel.title }}</option></select><InputError :message="form.errors.channel_id" /></label><label>Feature order<input v-model="form.feature_order" type="number" min="1" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.feature_order" /></label><label>Starts at<input v-model="form.featured_starts_at" type="datetime-local" required class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.featured_starts_at" /></label><label>Ends at<input v-model="form.featured_ends_at" type="datetime-local" required class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.featured_ends_at" /></label><div class="sm:col-span-2"><button :disabled="form.processing" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">Schedule placement</button></div></form></section><section class="rounded-lg bg-white shadow-sm"><div class="border-b p-5"><h3 class="font-semibold text-gray-900">Partner placement status</h3><p class="mt-1 text-sm text-gray-600">Every placement change is retained in the channel audit history.</p></div><ul v-if="placements.length" class="divide-y"><li v-for="placement in placements" :key="placement.id" class="flex flex-wrap items-center justify-between gap-3 p-5"><div><p class="font-medium text-gray-900">{{ placement.title }}</p><p class="text-sm text-gray-500">{{ new Date(placement.featured_starts_at).toLocaleString() }} → {{ new Date(placement.featured_ends_at).toLocaleString() }}</p></div><span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs capitalize text-gray-700">{{ placement.placement_status }}</span></li></ul><p v-else class="p-5 text-sm text-gray-500">No partner featured placements have been scheduled.</p></section></div></main>
    </AuthenticatedLayout>
</template>
