<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({ users: Array, roles: Array });
const page = usePage();
const form = useForm({ name: '', email: '', role: 'viewer' });
const addUser = () => form.post(route('admin.users.store'), { onSuccess: () => form.reset('name', 'email') });
const updateRole = (user, role) => router.patch(route('admin.users.update', user.id), { name: user.name, email: user.email, role });
</script>

<template>
    <AuthenticatedLayout><Head title="User access" /><template #header><h2 class="text-xl font-semibold text-gray-800">User access</h2></template><main class="py-8"><div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8"><p v-if="page.props.flash?.success" class="rounded bg-green-50 p-3 text-sm text-green-800">{{ page.props.flash.success }}</p><form class="grid gap-4 rounded-lg bg-white p-6 shadow-sm sm:grid-cols-4" @submit.prevent="addUser"><label>Name<input v-model="form.name" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.name" /></label><label>Email<input v-model="form.email" type="email" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="form.errors.email" /></label><label>Role<select v-model="form.role" class="mt-1 block w-full rounded border-gray-300"><option v-for="role in roles" :key="role" :value="role">{{ role }}</option></select></label><button class="self-end rounded bg-indigo-600 px-4 py-2 font-semibold text-white" :disabled="form.processing">Add Google user</button></form><section class="overflow-hidden rounded-lg bg-white shadow-sm"><table class="min-w-full text-sm"><thead class="bg-gray-50 text-left text-xs uppercase text-gray-500"><tr><th class="px-5 py-3">User</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Google linked</th></tr></thead><tbody class="divide-y"><tr v-for="user in users" :key="user.id"><td class="px-5 py-4">{{ user.name }}</td><td class="px-5 py-4">{{ user.email }}</td><td class="px-5 py-4"><select :value="user.role" class="rounded border-gray-300" @change="updateRole(user, $event.target.value)"><option v-for="role in roles" :key="role" :value="role">{{ role }}</option></select></td><td class="px-5 py-4">{{ user.google_id ? 'Yes' : 'Not yet' }}</td></tr></tbody></table></section></div></main></AuthenticatedLayout>
</template>
