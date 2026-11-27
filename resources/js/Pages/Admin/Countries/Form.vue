<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ country: Object });
const form = useForm({
    name: props.country?.name ?? '', iso_code: props.country?.iso_code ?? '', slug: props.country?.slug ?? '',
    default_locale: props.country?.default_locale ?? 'en', seo_state: props.country?.seo_state ?? 'draft',
    is_active: props.country?.is_active ?? true, meta_title: props.country?.meta_title ?? '',
    meta_description: props.country?.meta_description ?? '', intro: props.country?.intro ?? '',
});
const submit = () => props.country ? form.patch(route('admin.countries.update', props.country.id)) : form.post(route('admin.countries.store'));
</script>

<template>
    <Head :title="country ? `Edit ${country.name}` : 'Add country'" />
    <AuthenticatedLayout>
        <template #header><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">{{ country ? 'Edit country page' : 'Add country page' }}</h2><Link :href="route('admin.countries.index')" class="text-sm font-semibold text-indigo-600">Back to countries</Link></div></template>
        <main class="py-8"><form class="mx-auto max-w-4xl space-y-6 rounded-lg bg-white p-6 shadow-sm" @submit.prevent="submit"><section class="grid gap-5 sm:grid-cols-2"><label>Country name<input v-model="form.name" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.name" /></label><label>ISO code<input v-model="form.iso_code" maxlength="2" class="mt-1 block w-full rounded border-gray-300 uppercase" placeholder="NG" /><InputError :message="form.errors.iso_code" /></label><label>URL slug<input v-model="form.slug" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.slug" /></label><label>Default language<input v-model="form.default_locale" class="mt-1 block w-full rounded border-gray-300" placeholder="en" /><InputError :message="form.errors.default_locale" /></label><label>Page publication<select v-model="form.seo_state" class="mt-1 block w-full rounded border-gray-300"><option value="draft">Draft</option><option value="published">Published</option></select></label><label class="flex items-end gap-2 pb-2"><input v-model="form.is_active" type="checkbox" /><span>Include in public directory</span></label></section><section class="space-y-5 border-t pt-6"><div><h3 class="font-semibold text-gray-900">Country page content</h3><p class="mt-1 text-sm text-gray-500">Published pages require a useful local introduction.</p></div><label class="block">Meta title<input v-model="form.meta_title" maxlength="255" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.meta_title" /></label><label class="block">Meta description<input v-model="form.meta_description" maxlength="160" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.meta_description" /></label><label class="block">Local introduction<textarea v-model="form.intro" rows="7" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.intro" /></label></section><div class="flex justify-end border-t pt-6"><button :disabled="form.processing" class="rounded bg-indigo-600 px-5 py-2 font-semibold text-white disabled:opacity-50">{{ country ? 'Save country page' : 'Create country page' }}</button></div></form></main>
    </AuthenticatedLayout>
</template>
