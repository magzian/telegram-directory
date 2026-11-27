<script setup>
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { useDirectoryAnalytics } from '../../Composables/useDirectoryAnalytics';
const props = defineProps({ channel: Object, placement: { type: String, default: 'country' } });
const card = ref(null);
const { track } = useDirectoryAnalytics();
onMounted(() => {
  const observer = new IntersectionObserver(([entry]) => { if (entry.isIntersecting) { track('channel_card_impression', { channel_slug: props.channel.slug, placement: props.placement }); observer.disconnect(); } }, { threshold: 0.5 });
  observer.observe(card.value);
});
</script>

<template>
  <article ref="card" class="rounded-2xl border border-stone-700 bg-stone-900 p-5 shadow-sm">
    <div class="flex items-start justify-between gap-3"><p class="text-xs font-semibold uppercase tracking-wider text-amber-400">{{ channel.owner_type === 'exotic' ? 'Official Exotic' : 'Approved partner' }}</p><span v-if="channel.is_featured" class="rounded-full bg-amber-400/15 px-2 py-1 text-xs text-amber-300">Featured</span></div>
    <h3 class="mt-3 text-xl font-semibold"><Link :href="`/channel/${channel.slug}`" class="hover:text-amber-300">{{ channel.title }}</Link></h3>
    <p class="mt-2 line-clamp-3 text-sm leading-6 text-stone-300">{{ channel.summary }}</p>
    <div class="mt-5 flex items-center justify-between text-sm"><span class="text-stone-400">{{ channel.category?.name || channel.country?.name }}</span><a v-if="channel.join_url" :href="channel.join_url" class="font-semibold text-amber-300 hover:text-amber-200">Join Telegram <span aria-hidden="true">→</span></a></div>
  </article>
</template>
