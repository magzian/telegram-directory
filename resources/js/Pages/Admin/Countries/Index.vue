<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({ countries: Array });
const page = usePage();
</script>

<template>
    <Head title="Countries" />
    <AuthenticatedLayout>
        <template #header><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">Country pages</h2><div class="flex gap-4"><Link :href="route('admin.categories.index')" class="text-sm font-semibold text-indigo-600">Manage categories</Link><Link :href="route('admin.countries.create')" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Add country</Link></div></div></template>
        <main class="py-8"><div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"><p v-if="page.props.flash?.success" class="mb-4 rounded bg-green-50 p-3 text-sm text-green-800">{{ page.props.flash.success }}</p><div class="overflow-hidden rounded-lg bg-white shadow-sm"><table class="min-w-full divide-y divide-gray-200 text-sm"><thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-5 py-3">Country</th><th class="px-5 py-3">URL</th><th class="px-5 py-3">Publication</th><th class="px-5 py-3">Availability</th><th class="px-5 py-3"><span class="sr-only">Edit</span></th></tr></thead><tbody class="divide-y divide-gray-200"><tr v-for="country in countries" :key="country.id"><td class="px-5 py-4 font-medium text-gray-900">{{ country.name }} <span class="font-normal text-gray-500">({{ country.iso_code }})</span></td><td class="px-5 py-4 text-gray-700">/{{ country.slug }}</td><td class="px-5 py-4 capitalize text-gray-700">{{ country.seo_state }}</td><td class="px-5 py-4 text-gray-700">{{ country.is_active ? 'Active' : 'Hidden' }}</td><td class="px-5 py-4 text-right"><Link :href="route('admin.countries.edit', country.id)" class="font-semibold text-indigo-600">Edit</Link></td></tr></tbody></table><p v-if="!countries.length" class="p-6 text-gray-500">No countries yet. Add a reviewed launch market before publishing listings.</p></div></div></main>
    </AuthenticatedLayout>
</template>
