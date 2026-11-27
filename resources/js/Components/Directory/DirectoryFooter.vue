<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <footer class="border-t border-stone-800 bg-stone-950 px-5 py-8 text-sm text-stone-400"><div class="mx-auto flex max-w-6xl flex-wrap gap-x-5 gap-y-2"><Link href="/" class="hover:text-amber-300">Directory</Link><Link :href="route('privacy')" class="hover:text-amber-300">Privacy</Link><Link :href="route('terms')" class="hover:text-amber-300">Terms</Link><Link :href="route('reporting-policy')" class="hover:text-amber-300">Reporting policy</Link><span>Policies pending compliance approval before launch.</span></div></footer>
</template>
