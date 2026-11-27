<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import AgeNotice from '../../Components/Directory/AgeNotice.vue';
import AnalyticsConsent from '../../Components/Directory/AnalyticsConsent.vue';
import ChannelCard from '../../Components/Directory/ChannelCard.vue';
import DirectoryFooter from '../../Components/Directory/DirectoryFooter.vue';
import { useDirectoryAnalytics } from '../../Composables/useDirectoryAnalytics';
const props = defineProps({ country: Object, channels: Array, filters: Object, filterOptions: Object, seo: Object });
const query = ref(props.filters.q || '');
const ownership = ref(props.filters.ownership || '');
const category = ref(props.filters.category || '');
const language = ref(props.filters.language || '');
const { track } = useDirectoryAnalytics();
const filter = () => { track('directory_filter', { country_slug: props.country.slug, placement: 'country' }); router.get(`/${props.country.slug}`, { q: query.value || undefined, ownership: ownership.value || undefined, category: category.value || undefined, language: language.value || undefined }, { preserveState: true, replace: true }); };
onMounted(() => track('directory_page_view', { country_slug: props.country.slug, placement: 'country' }));
</script>

<template>
  <Head :title="country.meta_title || `Telegram channels in ${country.name}`"><meta v-if="country.meta_description" name="description" :content="country.meta_description" /><link rel="canonical" :href="seo.canonical_url" /><meta name="robots" :content="seo.robots" /></Head>
  <main class="min-h-screen bg-stone-950 text-stone-100"><div class="mx-auto max-w-6xl px-5 py-12">
    <nav class="text-sm text-stone-400"><Link href="/" class="hover:text-amber-300">Directory</Link><span class="mx-2">/</span>{{ country.name }}</nav>
    <h1 class="mt-5 text-4xl font-bold">Telegram channels in {{ country.name }}</h1>
    <p class="mt-4 max-w-3xl text-stone-300">{{ country.intro || 'Explore published, reviewed listings. Official Exotic channels appear first; partner placements are clearly identified.' }}</p>
    <form class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_auto_auto]" @submit.prevent="filter"><label class="sr-only" for="search">Search channels</label><input id="search" v-model="query" class="rounded-lg border-stone-700 bg-stone-900 text-stone-100" placeholder="Search channel name or topic" /><select v-model="ownership" class="rounded-lg border-stone-700 bg-stone-900 text-stone-100"><option value="">All listings</option><option value="exotic">Official Exotic</option><option value="partner">Approved partners</option></select><select v-model="category" class="rounded-lg border-stone-700 bg-stone-900 text-stone-100"><option value="">All categories</option><option v-for="option in filterOptions.categories" :key="option.slug" :value="option.slug">{{ option.name }}</option></select><select v-model="language" class="rounded-lg border-stone-700 bg-stone-900 text-stone-100"><option value="">All languages</option><option v-for="option in filterOptions.languages" :key="option" :value="option">{{ option }}</option></select><button class="rounded-lg bg-amber-400 px-5 py-2 font-semibold text-stone-950">Search</button></form>
    <section class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-3"><ChannelCard v-for="channel in channels" :key="channel.id" :channel="channel" placement="country" /></section>
    <p v-if="!channels.length" class="mt-10 rounded-xl border border-stone-700 p-6 text-stone-300">No live listings match these filters. We do not publish empty categories as search pages.</p>
  </div></main><DirectoryFooter /><AgeNotice /><AnalyticsConsent />
</template>
