<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const menuOpen = ref(false);
const role = computed(() => page.props.auth.user.role);
const canManage = computed(() => ['socials', 'admin'].includes(role.value));
const canModerate = computed(() => ['moderator', 'admin'].includes(role.value));
const canAdminister = computed(() => role.value === 'admin' || page.props.auth.user.is_super_admin);
const items = computed(() => [
    { label: 'Overview', icon: '◫', href: route('dashboard'), active: 'dashboard', show: true },
    { label: 'Channel register', icon: '◈', href: route('admin.channels.index'), active: 'admin.channels.*', show: canManage.value },
    { label: 'Countries & categories', icon: '◎', href: route('admin.countries.index'), active: 'admin.countries.*|admin.categories.*', show: canManage.value },
    { label: 'Operations', icon: '◌', href: route('admin.operations.index'), active: 'admin.operations.*', show: canManage.value || canModerate.value },
    { label: 'Moderation', icon: '△', href: route('admin.moderation.index'), active: 'admin.moderation.*', show: canModerate.value },
    { label: 'Partner reviews', icon: '◇', href: route('admin.partner-reviews.index'), active: 'admin.partner-reviews.*', show: canModerate.value },
    { label: 'Partner workflow', icon: '◐', href: route('admin.partner-submissions.index'), active: 'admin.partner-submissions.*|admin.partner-agreements.*', show: canManage.value || canModerate.value },
    { label: 'Featured placements', icon: '★', href: route('admin.featured-placements.index'), active: 'admin.featured-placements.*', show: canManage.value },
    { label: 'Telegram posting', icon: '✦', href: route('admin.telegram-posts.index'), active: 'admin.telegram-posts.*', show: canManage.value },
    { label: 'User access', icon: '◉', href: route('admin.users.index'), active: 'admin.users.*', show: canAdminister.value },
]);
const active = (item) => item.active.split('|').some((name) => route().current(name));
</script>

<template>
    <div class="min-h-screen bg-[#f4f5f1] text-[#123d33]">
        <div v-if="menuOpen" class="fixed inset-0 z-30 bg-[#052e25]/40 lg:hidden" @click="menuOpen = false" />
        <aside :class="menuOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col border-r border-[#dce5df] bg-[#fbfcfa] px-5 py-6 transition-transform lg:translate-x-0">
            <Link :href="route('dashboard')" class="flex items-center gap-3 px-2"><span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#0a5c48] text-lg font-black text-[#e7f4df]">E</span><span><span class="block text-lg font-bold tracking-tight">Exotic</span><span class="block text-xs font-medium uppercase tracking-[0.16em] text-[#719086]">Directory admin</span></span></Link>
            <p class="mt-10 px-3 text-[11px] font-bold uppercase tracking-[0.16em] text-[#8aa096]">Workspace</p>
            <nav class="mt-3 space-y-1"><Link v-for="item in items.filter((item) => item.show)" :key="item.label" :href="item.href" :class="active(item) ? 'bg-[#dff0e8] text-[#075440]' : 'text-[#59766b] hover:bg-[#edf3ef] hover:text-[#075440]'" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold"><span class="grid h-6 w-6 place-items-center text-base">{{ item.icon }}</span>{{ item.label }}</Link></nav>
            <div class="mt-auto rounded-2xl bg-[#eef5f0] p-4"><p class="text-xs font-semibold uppercase tracking-wide text-[#6f8c80]">Signed in as</p><p class="mt-2 truncate font-semibold">{{ page.props.auth.user.name }}</p><p class="truncate text-sm text-[#6f8c80]">{{ role }}</p><div class="mt-4 flex gap-3 text-sm font-semibold"><Link :href="route('profile.edit')" class="text-[#0a5c48]">Profile</Link><Link :href="route('logout')" method="post" as="button" class="text-[#8e4036]">Log out</Link></div></div>
        </aside>
        <div class="lg:pl-72"><header class="sticky top-0 z-20 flex min-h-20 items-center justify-between border-b border-[#dce5df] bg-[#fbfcfa]/95 px-5 backdrop-blur sm:px-8"><button class="grid h-10 w-10 place-items-center rounded-xl border border-[#dce5df] lg:hidden" @click="menuOpen = true">☰</button><div class="hidden lg:block"><p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#789287]">Exotic Telegram Directory</p><p class="mt-1 text-sm text-[#5c766c]">Operational workspace</p></div><div class="flex items-center gap-3"><span class="hidden rounded-full bg-[#e7f4df] px-3 py-1.5 text-xs font-bold text-[#0a5c48] sm:inline">{{ role }}</span><span class="grid h-10 w-10 place-items-center rounded-full bg-[#0a5c48] text-sm font-bold text-white">{{ page.props.auth.user.name.slice(0, 1).toUpperCase() }}</span></div></header>
            <header v-if="$slots.header" class="px-5 pt-8 sm:px-8"><slot name="header" /></header>
            <main class="px-5 pb-10 sm:px-8"><slot /></main>
        </div>
    </div>
</template>
