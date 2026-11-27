<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const acknowledge = () => router.post(route('age-confirmation.store'), { acknowledged: true }, { preserveScroll: true });
</script>

<template>
    <div v-if="!page.props.directory?.adultAcknowledged" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/95 p-5" role="dialog" aria-modal="true" aria-labelledby="age-notice-title"><div class="max-w-lg rounded-2xl border border-stone-700 bg-stone-900 p-7 text-stone-100 shadow-2xl"><p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-400">Adult-only notice</p><h2 id="age-notice-title" class="mt-3 text-2xl font-bold">Confirm that you may continue.</h2><p class="mt-4 leading-7 text-stone-300">This directory links to Telegram communities that may be adult-oriented. Continue only if you are at least 18, or the age of majority in your location, and may lawfully access these services.</p><p class="mt-3 text-sm text-stone-400">Review our <Link :href="route('terms')" class="text-amber-300 underline">Terms</Link> and <Link :href="route('privacy')" class="text-amber-300 underline">Privacy notice</Link>. Policy text requires compliance approval before launch.</p><button class="mt-6 rounded-lg bg-amber-400 px-5 py-3 font-semibold text-stone-950" @click="acknowledge">I am eligible to continue</button></div></div>
</template>
