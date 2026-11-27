<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AgeNotice from '../../Components/Directory/AgeNotice.vue';
import AnalyticsConsent from '../../Components/Directory/AnalyticsConsent.vue';
import ChannelCard from '../../Components/Directory/ChannelCard.vue';
import DirectoryFooter from '../../Components/Directory/DirectoryFooter.vue';
defineProps({ countries: Array, featuredChannels: Array, seo: Object });
</script>

<template>
  <Head title="Discover Telegram channels"><link rel="canonical" :href="seo.canonical_url" /><meta name="robots" :content="seo.robots" /></Head>
  <main class="min-h-screen bg-stone-950 text-stone-100">
    <section class="mx-auto max-w-6xl px-5 py-16 sm:py-24">
      <p class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-400">Exotic Telegram Directory</p>
      <h1 class="mt-5 max-w-3xl text-4xl font-bold tracking-tight sm:text-6xl">Find verified Telegram communities by country.</h1>
      <p class="mt-6 max-w-2xl text-lg leading-8 text-stone-300">Browse official Exotic channels and clearly labelled approved partners. Listings are reviewed, links are monitored, and unavailable data is never presented as zero.</p>
      <div class="mt-10 flex flex-wrap gap-3">
        <Link v-for="country in countries" :key="country.id" :href="`/${country.slug}`" class="rounded-full border border-stone-700 px-5 py-3 font-medium transition hover:border-amber-400 hover:text-amber-300">{{ country.name }}</Link>
      </div>
    </section>
    <section class="bg-stone-900 py-14">
      <div class="mx-auto max-w-6xl px-5"><h2 class="text-2xl font-bold">Official featured channels</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3"><ChannelCard v-for="channel in featuredChannels" :key="channel.id" :channel="channel" placement="featured" /></div>
        <p v-if="!featuredChannels.length" class="mt-5 text-stone-400">Verified channel listings will appear here once Socials publishes the register.</p>
      </div>
    </section>
  </main><DirectoryFooter /><AgeNotice /><AnalyticsConsent />
</template>

