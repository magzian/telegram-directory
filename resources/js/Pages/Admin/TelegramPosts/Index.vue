<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    eligibleChannels: Array,
    posts: Array,
    templates: Array,
    campaigns: Array,
    postingEnabled: Boolean,
});

const page = usePage();
const canApprove = computed(() => page.props.auth.user.role === 'admin' || page.props.auth.user.is_super_admin);
const form = useForm({ channel_id: '', body: '', cta_url: '', scheduled_at: '' });
const templateForm = useForm({ name: '', body: '', cta_url: '', button_label: '', media: null });
const campaignForm = useForm({ name: '', template_ids: [], channel_ids: [], interval_minutes: 60, starts_at: '', ends_at: '' });
const previewUrl = ref(null);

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

function submitTemplate() {
    templateForm.post(route('admin.telegram-post-templates.store'), { forceFormData: true, onSuccess: () => { templateForm.reset(); previewUrl.value = null; } });
}

function selectMedia(event) {
    const [file] = event.target.files;
    templateForm.media = file ?? null;
    previewUrl.value = file?.type.startsWith('image/') ? URL.createObjectURL(file) : null;
}

function submitCampaign() {
    campaignForm.post(route('admin.telegram-post-campaigns.store'), { onSuccess: () => campaignForm.reset('name', 'template_ids', 'channel_ids', 'starts_at', 'ends_at') });
}

function approveTemplate(template) {
    useForm({}).patch(route('admin.telegram-post-templates.approve', template.id));
}

function activateCampaign(campaign) {
    useForm({}).patch(route('admin.telegram-post-campaigns.activate', campaign.id));
}

function pauseCampaign(campaign) {
    useForm({}).patch(route('admin.telegram-post-campaigns.pause', campaign.id));
}

function formatDate(value) {
    return value ? new Date(value).toLocaleString() : '—';
}

const calendarDays = computed(() => {
    const start = new Date();
    start.setHours(0, 0, 0, 0);

    return Array.from({ length: 7 }, (_, index) => {
        const day = new Date(start);
        day.setDate(start.getDate() + index);
        const end = new Date(day);
        end.setDate(day.getDate() + 1);
        const entries = [];

        props.campaigns.filter((campaign) => campaign.status === 'active' && campaign.next_run_at).forEach((campaign) => {
            let run = new Date(campaign.next_run_at);
            const campaignEnd = campaign.ends_at ? new Date(campaign.ends_at) : null;
            let safety = 0;

            while (run < end && safety < 100) {
                if (run >= day && (!campaignEnd || run < campaignEnd)) {
                    entries.push({ id: `${campaign.id}-${run.toISOString()}`, name: campaign.name, time: run.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }), targets: campaign.channels.length });
                }
                run = new Date(run.getTime() + campaign.interval_minutes * 60_000);
                safety += 1;
            }
        });

        return { label: day.toLocaleDateString([], { weekday: 'short', month: 'short', day: 'numeric' }), entries };
    });
});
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
                    <h3 class="font-semibold text-gray-900">Reusable content templates</h3>
                    <p class="mt-1 text-sm text-gray-600">Create multiple drafts. Administrators approve templates before they can be selected randomly by a campaign.</p>
                    <form class="mt-5 grid gap-4 sm:grid-cols-2" @submit.prevent="submitTemplate">
                        <label>Template name<input v-model="templateForm.name" required class="mt-1 block w-full rounded border-gray-300" placeholder="Nigeria evening offer" /><InputError :message="templateForm.errors.name" /></label>
                        <label>Button label (optional)<input v-model="templateForm.button_label" class="mt-1 block w-full rounded border-gray-300" placeholder="Open offer" /><InputError :message="templateForm.errors.button_label" /></label>
                        <label class="sm:col-span-2">Message<textarea v-model="templateForm.body" required rows="4" class="mt-1 block w-full rounded border-gray-300" placeholder="Approved, rights-cleared Telegram copy only." /><InputError :message="templateForm.errors.body" /></label>
                        <label class="sm:col-span-2">Button or inline URL<input v-model="templateForm.cta_url" type="url" class="mt-1 block w-full rounded border-gray-300" placeholder="https://www.exotic-example.com/?utm_source=telegram&amp;utm_medium=social" /><InputError :message="templateForm.errors.cta_url" /></label>
                        <label>Image, MP4 video, or PDF (optional)<input type="file" accept="image/jpeg,image/png,image/webp,video/mp4,application/pdf" class="mt-1 block w-full text-sm" @change="selectMedia" /><InputError :message="templateForm.errors.media" /></label>
                        <div v-if="previewUrl" class="overflow-hidden rounded border border-gray-200"><img :src="previewUrl" alt="Selected template media preview" class="h-32 w-full object-cover" /></div>
                        <div class="sm:col-span-2"><button :disabled="templateForm.processing" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">Save template draft</button></div>
                    </form>
                    <div v-if="templates.length" class="mt-6 grid gap-3 lg:grid-cols-2"><article v-for="template in templates" :key="template.id" class="rounded border p-4"><div class="flex items-start justify-between gap-3"><div><p class="font-semibold text-gray-900">{{ template.name }}</p><p class="text-xs capitalize text-gray-500">{{ template.status }} · {{ template.author?.name ?? 'Unknown author' }}</p></div><button v-if="canApprove && template.status === 'draft'" class="text-sm font-semibold text-indigo-600" @click="approveTemplate(template)">Approve</button></div><p class="mt-3 whitespace-pre-wrap text-sm text-gray-700">{{ template.body }}</p><p v-if="template.button_label && template.cta_url" class="mt-3 inline-flex rounded bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white">{{ template.button_label }}</p><p v-else-if="template.cta_url" class="mt-3 break-all text-sm text-indigo-700">{{ template.cta_url }}</p><p v-if="template.media_name" class="mt-3 text-xs text-gray-500">Media: {{ template.media_name }} ({{ template.media_type }})</p></article></div>
                </section>

                <section class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-900">Multi-channel campaign scheduler</h3>
                    <p class="mt-1 text-sm text-gray-600">Each run selects one approved template at random, then creates one tracked post for every selected channel. A scheduler interruption runs the next due set once when it returns; it never creates a catch-up flood.</p>
                    <form class="mt-5 grid gap-4 sm:grid-cols-2" @submit.prevent="submitCampaign">
                        <label>Campaign name<input v-model="campaignForm.name" required class="mt-1 block w-full rounded border-gray-300" placeholder="Nigeria hourly rotation" /><InputError :message="campaignForm.errors.name" /></label>
                        <label>Repeat every minutes<input v-model.number="campaignForm.interval_minutes" type="number" min="15" max="10080" required class="mt-1 block w-full rounded border-gray-300" /><InputError :message="campaignForm.errors.interval_minutes" /></label>
                        <label>Starts at<input v-model="campaignForm.starts_at" type="datetime-local" required class="mt-1 block w-full rounded border-gray-300" /><InputError :message="campaignForm.errors.starts_at" /></label>
                        <label>Ends at (optional)<input v-model="campaignForm.ends_at" type="datetime-local" class="mt-1 block w-full rounded border-gray-300" /><InputError :message="campaignForm.errors.ends_at" /></label>
                        <fieldset><legend class="text-sm font-medium">Approved templates</legend><label v-for="template in templates.filter((template) => template.status === 'approved')" :key="template.id" class="mt-2 flex gap-2 text-sm"><input v-model="campaignForm.template_ids" type="checkbox" :value="template.id" />{{ template.name }}</label><InputError :message="campaignForm.errors.template_ids" /></fieldset>
                        <fieldset><legend class="text-sm font-medium">Target channels</legend><label v-for="channel in eligibleChannels" :key="channel.id" class="mt-2 flex gap-2 text-sm"><input v-model="campaignForm.channel_ids" type="checkbox" :value="channel.id" />{{ channel.title }}</label><InputError :message="campaignForm.errors.channel_ids" /></fieldset>
                        <div class="sm:col-span-2"><button :disabled="campaignForm.processing" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">Save campaign draft</button></div>
                    </form>
                    <div class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-3"><article v-for="campaign in campaigns" :key="campaign.id" class="rounded border p-4"><div class="flex justify-between gap-3"><p class="font-semibold text-gray-900">{{ campaign.name }}</p><span class="rounded-full bg-gray-100 px-2 py-1 text-xs capitalize">{{ campaign.status }}</span></div><p class="mt-2 text-sm text-gray-600">Every {{ campaign.interval_minutes }} min · next {{ formatDate(campaign.next_run_at) }}</p><p class="mt-1 text-sm text-gray-600">{{ campaign.templates.map((template) => template.name).join(', ') }} → {{ campaign.channels.map((channel) => channel.title).join(', ') }}</p><div v-if="canApprove" class="mt-3 flex gap-3"><button v-if="campaign.status === 'draft' || campaign.status === 'paused'" class="text-sm font-semibold text-indigo-600" @click="activateCampaign(campaign)">Activate</button><button v-if="campaign.status === 'active'" class="text-sm font-semibold text-rose-600" @click="pauseCampaign(campaign)">Pause</button></div></article></div>
                </section>

                <section class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-900">Seven-day delivery calendar</h3>
                    <p class="mt-1 text-sm text-gray-600">Shows the next runs derived from active campaign intervals. The scheduler is the source of delivery; this calendar is an operational preview.</p>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-7"><article v-for="day in calendarDays" :key="day.label" class="min-h-32 rounded border p-3"><p class="text-sm font-semibold text-gray-800">{{ day.label }}</p><ul v-if="day.entries.length" class="mt-3 space-y-2"><li v-for="entry in day.entries" :key="entry.id" class="rounded bg-indigo-50 p-2 text-xs text-indigo-900"><strong>{{ entry.time }}</strong><br>{{ entry.name }} · {{ entry.targets }} channels</li></ul><p v-else class="mt-3 text-xs text-gray-400">No active run</p></article></div>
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
