<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { reactive } from 'vue';

const props = defineProps({ categories: Array });
const page = usePage();
const createForm = useForm({ name: '', slug: '', is_active: true });
const edits = reactive(Object.fromEntries(props.categories.map((category) => [category.id, { ...category }])));
const create = () => createForm.post(route('admin.categories.store'), { onSuccess: () => createForm.reset('name', 'slug') });
const update = (category) => router.patch(route('admin.categories.update', category.id), edits[category.id]);
</script>

<template>
    <Head title="Categories" />
    <AuthenticatedLayout>
        <template #header><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">Channel categories</h2><Link :href="route('admin.countries.index')" class="text-sm font-semibold text-indigo-600">Manage countries</Link></div></template>
        <main class="py-8"><div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8"><p v-if="page.props.flash?.success" class="rounded bg-green-50 p-3 text-sm text-green-800">{{ page.props.flash.success }}</p><form class="grid gap-4 rounded-lg bg-white p-6 shadow-sm sm:grid-cols-[1fr_1fr_auto_auto]" @submit.prevent="create"><label>Name<input v-model="createForm.name" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="createForm.errors.name" /></label><label>Slug<input v-model="createForm.slug" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="createForm.errors.slug" /></label><label class="flex items-end gap-2 pb-2"><input v-model="createForm.is_active" type="checkbox" />Active</label><button :disabled="createForm.processing" class="self-end rounded bg-indigo-600 px-4 py-2 font-semibold text-white">Add category</button></form><div class="space-y-3"><form v-for="category in categories" :key="category.id" class="grid gap-4 rounded-lg bg-white p-5 shadow-sm sm:grid-cols-[1fr_1fr_auto_auto]" @submit.prevent="update(category)"><label>Name<input v-model="edits[category.id].name" class="mt-1 block w-full rounded border-gray-300" /></label><label>Slug<input v-model="edits[category.id].slug" class="mt-1 block w-full rounded border-gray-300" /></label><label class="flex items-end gap-2 pb-2"><input v-model="edits[category.id].is_active" type="checkbox" />Active</label><button class="self-end rounded border border-indigo-600 px-4 py-2 font-semibold text-indigo-600">Save</button></form><p v-if="!categories.length" class="rounded-lg bg-white p-6 text-gray-500 shadow-sm">Create categories before importing channels that reference them.</p></div></div></main>
    </AuthenticatedLayout>
</template>
