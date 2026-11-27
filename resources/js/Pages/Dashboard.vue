<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
const page = usePage();
const canManageChannels = ['socials', 'admin'].includes(page.props.auth.user.role);
const canModerate = ['moderator', 'admin'].includes(page.props.auth.user.role);
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        <p>Use the directory tools available to your role.</p>
                        <Link v-if="canManageChannels" :href="route('admin.channels.index')" class="mt-4 inline-block font-semibold text-indigo-600">Open channel register →</Link>
                        <Link v-if="canManageChannels" :href="route('admin.countries.index')" class="mt-4 ml-4 inline-block font-semibold text-indigo-600">Manage countries and categories →</Link>
                        <Link v-if="canManageChannels || canModerate" :href="route('admin.operations.index')" class="mt-4 ml-4 inline-block font-semibold text-indigo-600">View directory operations →</Link>
                        <Link v-if="canModerate" :href="route('admin.moderation.index')" class="mt-4 ml-4 inline-block font-semibold text-indigo-600">Open moderation queue →</Link>
                        <Link v-if="canModerate" :href="route('admin.partner-reviews.index')" class="mt-4 ml-4 inline-block font-semibold text-indigo-600">Review partner listings →</Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
