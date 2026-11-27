<script setup>
import { router, usePage } from '@inertiajs/vue3';
const page = usePage();
const choose = (consent) => router.post(route('analytics-consent.store'), { consent }, { preserveScroll: true });
</script>

<template><aside v-if="!page.props.directory?.analyticsConsent" class="fixed inset-x-4 bottom-4 z-40 mx-auto max-w-xl rounded-xl border border-stone-700 bg-stone-900 p-4 text-sm text-stone-200 shadow-xl"><p>Allow anonymous aggregate measurement to improve this directory? We do not collect Telegram identities or private content.</p><div class="mt-3 flex gap-3"><button class="rounded bg-amber-400 px-3 py-2 font-semibold text-stone-950" @click="choose('granted')">Allow</button><button class="rounded border border-stone-600 px-3 py-2" @click="choose('denied')">Decline</button></div></aside></template>
