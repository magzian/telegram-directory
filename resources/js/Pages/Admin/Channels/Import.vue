<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const form = useForm({ csv: null, dry_run: true });
const submit = () => form.post(route('admin.channels.import.store'));
</script>

<template>
    <Head title="Import channel register" />
    <AuthenticatedLayout>
        <template #header><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">Import channel register</h2><Link :href="route('admin.channels.index')" class="text-sm font-semibold text-indigo-600">Back to register</Link></div></template>
        <main class="py-8"><div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow-sm"><p class="text-gray-700">Load reviewed Exotic-owned channels from CSV. Existing listings with the same slug are updated; all other rows create a new listing.</p><a :href="route('admin.channels.import.template')" class="mt-4 inline-block font-semibold text-indigo-600">Download CSV template</a><p v-if="page.props.flash?.success" class="mt-4 rounded bg-green-50 p-3 text-sm text-green-800">{{ page.props.flash.success }}</p><form class="mt-6 space-y-5" @submit.prevent="submit"><label class="block font-medium text-gray-700">CSV file<input type="file" accept=".csv,text/csv" class="mt-2 block w-full" @input="form.csv = $event.target.files[0]" /></label><InputError :message="form.errors.csv" /><label class="flex items-center gap-2 text-sm text-gray-700"><input v-model="form.dry_run" type="checkbox" />Validate only (recommended before importing)</label><button :disabled="form.processing" class="rounded bg-indigo-600 px-5 py-2 font-semibold text-white disabled:opacity-50">{{ form.dry_run ? 'Validate CSV' : 'Import channels' }}</button></form></div></main>
    </AuthenticatedLayout>
</template>
