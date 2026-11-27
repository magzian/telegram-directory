<script setup>
import DirectoryFooter from '@/Components/Directory/DirectoryFooter.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ policy: Object });
</script>

<template>
    <Head :title="policy.title"><meta name="robots" content="noindex,follow" /></Head>
    <main class="min-h-screen bg-stone-950 text-stone-100"><article class="mx-auto max-w-3xl px-5 py-14"><Link href="/" class="text-sm font-semibold text-amber-300">← Directory</Link><p class="mt-10 text-xs font-semibold uppercase tracking-[0.2em] text-amber-400">Draft for compliance review</p><h1 class="mt-3 text-4xl font-bold">{{ policy.title }}</h1><p class="mt-5 text-lg leading-8 text-stone-300">{{ policy.description }}</p><section v-for="section in policy.sections" :key="section[0]" class="mt-9 border-t border-stone-800 pt-7"><h2 class="text-xl font-semibold">{{ section[0] }}</h2><p class="mt-3 leading-7 text-stone-300">{{ section[1] }}</p></section></article></main><DirectoryFooter />
</template>
