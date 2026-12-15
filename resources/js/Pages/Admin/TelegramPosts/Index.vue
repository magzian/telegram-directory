<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    eligibleChannels: Array,
    posts: Array,
    postingEnabled: Boolean,
});

const page = usePage();
const canApprove = computed(() => page.props.auth.user.role === 'admin' || page.props.auth.user.is_super_admin);
const form = useForm({ channel_id: '', body: '', cta_url: '', scheduled_at: '' });

function submit() {
    form.post(route('admin.telegram-posts.store'), { onSuccess: () => form.reset() });
}

function approve(post) {
    useForm({ scheduled_at: post.scheduled_at?.slice(0, 16) ?? '' })
        .patch(route('admin.telegram-posts.approve', post.id));
}

function publish(post) {
    useForm({}).post(route('admin.telegram-posts.publish', post.id));
}

function formatDate(value) {
    return value ? new Date(value).toLocaleString() : '—';
}
</script>

<template>
    <Head title="Telegram posting" />
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Telegram posting</h2>
                <p class="mt-1 text-sm text-gray-600">Draft safe text posts for approved Exotic-owned channels. Public directory pages never display their content.</p>
            </div>
        </template>

        <main class="py-8">
            <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
                <section :class="postingEnabled ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-amber-200 bg-amber-50 text-amber-900'" class="rounded-lg border p-4 text-sm">
                    <p class="font-semibold">{{ postingEnabled ? 'Telegram delivery is enabled.' : 'Telegram delivery is disabled.' }}</p>
                    <p class="mt-1">{{ postingEnabled ? 'Only an approved post for a Bot API-ready owned channel can be queued.' : 'Drafting and approval remain available, but scheduled posts will stay pending until TELEGRAM_POSTING_ENABLED and an approved bot token are configured.' }}</p>
                </section>

                <section class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-900">Create a post draft</h3>
                    <p class="mt-1 text-sm text-gray-600">Posts require administrator approval. Automatic retries are deliberately disabled to avoid accidental duplicate Telegram messages.</p>
                    <form class="mt-5 grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
                        <label>
                            Eligible Exotic channel
                            <select v-model="form.channel_id" required class="mt-1 block w-full rounded border-gray-300">
                                <option value="">Select a Bot API-ready channel</option>
                                <option v-for="channel in eligibleChannels" :key="channel.id" :value="channel.id">{{ channel.title }} · {{ channel.telegram_chat_id }}</option>
                            </select>
                            <InputError :message="form.errors.channel_id" />
                        </label>
                        <label>
                            Schedule after approval (optional)
                            <input v-model="form.scheduled_at" type="datetime-local" class="mt-1 block w-full rounded border-gray-300" />
                            <InputError :message="form.errors.scheduled_at" />
                        </label>
                        <label class="sm:col-span-2">
                            Message
                            <textarea v-model="form.body" required maxlength="4096" rows="6" class="mt-1 block w-full rounded border-gray-300" placeholder="Approved, rights-cleared Telegram copy only." />
                            <InputError :message="form.errors.body" />
                        </label>
                        <label class="sm:col-span-2">
                            Optional call-to-action URL
                            <input v-model="form.cta_url" type="url" class="mt-1 block w-full rounded border-gray-300" placeholder="https://www.exotic-example.com/?utm_source=telegram&amp;utm_medium=social&amp;utm_campaign=..." />
                            <InputError :message="form.errors.cta_url" />
                        </label>
                        <div class="sm:col-span-2">
                            <button :disabled="form.processing || !eligibleChannels.length" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">Save draft</button>
                            <p v-if="!eligibleChannels.length" class="mt-2 text-sm text-amber-700">No channel is eligible yet. Record a Telegram chat ID and a ready Bot API integration for a live Exotic-owned channel.</p>
                        </div>
                    </form>
                </section>

                <section class="rounded-lg bg-white shadow-sm">
                    <div class="border-b p-5">
                        <h3 class="font-semibold text-gray-900">Post history</h3>
                        <p class="mt-1 text-sm text-gray-600">A failed request may have reached Telegram; verify the target channel before creating a new draft.</p>
                    </div>
                    <ul v-if="posts.length" class="divide-y">
                        <li v-for="post in posts" :key="post.id" class="space-y-3 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-medium text-gray-900">{{ post.channel?.title ?? 'Deleted channel' }}</p>
                                    <p class="text-sm text-gray-500">Drafted by {{ post.author?.name ?? 'Unknown user' }} · {{ formatDate(post.created_at) }}</p>
                                </div>
                                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium capitalize text-gray-700">{{ post.status }}</span>
                            </div>
                            <p class="whitespace-pre-wrap text-sm text-gray-700">{{ post.body }}</p>
                            <p v-if="post.cta_url" class="break-all text-sm text-indigo-700">{{ post.cta_url }}</p>
                            <dl class="grid gap-2 text-sm text-gray-600 sm:grid-cols-3">
                                <div><dt class="font-medium text-gray-700">Scheduled</dt><dd>{{ formatDate(post.scheduled_at) }}</dd></div>
                                <div><dt class="font-medium text-gray-700">Approved by</dt><dd>{{ post.approver?.name ?? '—' }}</dd></div>
                                <div><dt class="font-medium text-gray-700">Telegram message ID</dt><dd>{{ post.telegram_message_id ?? '—' }}</dd></div>
                            </dl>
                            <p v-if="post.failure_message" class="rounded bg-rose-50 p-3 text-sm text-rose-800">{{ post.failure_message }}</p>
                            <div v-if="canApprove" class="flex flex-wrap gap-3">
                                <button v-if="post.status === 'draft'" class="text-sm font-semibold text-indigo-600" @click="approve(post)">Approve {{ post.scheduled_at ? 'and schedule' : 'for publishing' }}</button>
                                <button v-if="post.status === 'approved'" :disabled="!postingEnabled" class="text-sm font-semibold text-indigo-600 disabled:opacity-50" @click="publish(post)">Queue for publishing now</button>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="p-5 text-sm text-gray-500">No Telegram post drafts have been created.</p>
                </section>
            </div>
        </main>
    </AuthenticatedLayout>
</template>
