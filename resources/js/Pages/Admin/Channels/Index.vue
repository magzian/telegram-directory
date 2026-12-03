<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ channels: Array });
</script>

<template>
    <Head title="Channel register" />
    <AuthenticatedLayout>
        <template #header><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">Channel register</h2><div class="flex items-center gap-4"><Link :href="route('admin.channels.import.create')" class="text-sm font-semibold text-indigo-600">Import CSV</Link><Link :href="route('admin.channels.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Add channel</Link></div></div></template>
        <main class="py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><table class="min-w-full divide-y divide-gray-200 text-sm"><thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-5 py-3">Channel</th><th class="px-5 py-3">Country</th><th class="px-5 py-3">Type</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-gray-200"><tr v-for="channel in channels" :key="channel.id"><td class="px-5 py-4"><p class="font-medium text-gray-900">{{ channel.title }}</p><p class="text-gray-500">/{{ channel.slug }}</p></td><td class="px-5 py-4 text-gray-700">{{ channel.country }}</td><td class="px-5 py-4 capitalize text-gray-700">{{ channel.owner_type }}</td><td class="px-5 py-4"><span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs capitalize text-gray-700">{{ channel.status.replace('_', ' ') }}</span></td><td class="px-5 py-4 text-right"><div class="flex justify-end gap-4"><Link :href="route('admin.channels.invite-links.index', channel.id)" class="font-semibold text-indigo-600">Invite links</Link><Link :href="route('admin.channels.edit', channel.id)" class="font-semibold text-indigo-600">Edit</Link></div></td></tr></tbody></table><p v-if="!channels.length" class="p-6 text-gray-500">No channels yet. Add a reviewed listing to begin.</p></div></div></main>
    </AuthenticatedLayout>
</template>
