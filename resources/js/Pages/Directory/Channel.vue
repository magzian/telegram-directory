<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AgeNotice from '../../Components/Directory/AgeNotice.vue';
import AnalyticsConsent from '../../Components/Directory/AnalyticsConsent.vue';
import DirectoryFooter from '../../Components/Directory/DirectoryFooter.vue';
const props = defineProps({ channel: Object, seo: Object });
const report = useForm({ reason_category: 'broken_link', details: '' });
const submitReport = () => report.post(`/channel/${props.channel.slug}/reports`, { preserveScroll: true, onSuccess: () => report.reset('details') });
</script>

<template>
  <Head :title="channel.title"><link rel="canonical" :href="seo.canonical_url" /><meta name="robots" :content="seo.robots" /></Head>
  <main class="min-h-screen bg-stone-950 text-stone-100"><article class="mx-auto max-w-3xl px-5 py-12">
    <Link :href="`/${channel.country.slug}`" class="text-sm text-amber-300 hover:text-amber-200">← {{ channel.country.name }}</Link>
    <p class="mt-8 text-xs font-semibold uppercase tracking-wider text-amber-400">{{ channel.owner_type === 'exotic' ? 'Official Exotic channel' : 'Approved partner listing' }}</p>
    <h1 class="mt-3 text-4xl font-bold">{{ channel.title }}</h1><p class="mt-5 text-lg leading-8 text-stone-300">{{ channel.description || channel.summary }}</p>
    <p class="mt-5 text-sm text-stone-400">Last verified: {{ channel.last_verified_at ? new Date(channel.last_verified_at).toLocaleDateString() : 'Pending verification' }}.</p>
    <p v-if="channel.subscriber_data.count !== null" class="mt-2 text-sm text-stone-300">Latest authorized subscriber count: {{ channel.subscriber_data.count.toLocaleString() }} <span class="text-stone-500">({{ new Date(channel.subscriber_data.observed_at).toLocaleDateString() }})</span></p><p v-else class="mt-2 text-sm text-stone-500">Subscriber data: {{ channel.subscriber_data.status === 'unavailable' ? 'Unavailable until an authorized source is configured.' : channel.subscriber_data.status }}.</p>
    <a v-if="channel.join_url" :href="channel.join_url" class="mt-8 inline-flex rounded-lg bg-amber-400 px-5 py-3 font-semibold text-stone-950">Join on Telegram <span class="ml-2" aria-hidden="true">↗</span></a><p v-else class="mt-8 rounded-lg border border-amber-400/40 p-4 text-amber-200">This channel’s join link is unavailable. Please check back after it has been verified.</p>
    <form class="mt-14 border-t border-stone-800 pt-8" @submit.prevent="submitReport"><h2 class="text-xl font-semibold">Report a channel issue</h2><select v-model="report.reason_category" class="mt-4 rounded-lg border-stone-700 bg-stone-900 text-stone-100"><option value="broken_link">Broken link</option><option value="illegal_content">Illegal content</option><option value="scam">Scam</option><option value="other">Other</option></select><textarea v-model="report.details" class="mt-3 block w-full rounded-lg border-stone-700 bg-stone-900 text-stone-100" placeholder="Optional details" /><button class="mt-3 rounded-lg border border-stone-600 px-4 py-2">Send report</button></form>
  </article></main><DirectoryFooter /><AgeNotice /><AnalyticsConsent />
</template>
