<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Compass, LayoutGrid, Menu, PlusSquare, Settings, Sparkles, UserRound } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { getInitials } from '@/composables/useInitials';
import { toUrl } from '@/lib/utils';
import { dashboard } from '@/routes';
import type { BreadcrumbItem, NavItem } from '@/types';

const props = withDefaults(defineProps<{
    breadcrumbs?: BreadcrumbItem[];
}>(), {
    breadcrumbs: () => [],
});

const page = usePage();
const auth = computed(() => page.props.auth as { user: { id: number; name: string; avatar?: string | null } | null });
const { isCurrentUrl, whenCurrentUrl } = useCurrentUrl();
const user = computed(() => auth.value.user);

const mainNavItems = computed<NavItem[]>(() => [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Jelajah Karya',
        href: '/',
        icon: Compass,
    },
    {
        title: 'Portofolio Saya',
        href: user.value ? `/creators/${user.value.id}` : '/',
        icon: Sparkles,
    },
    {
        title: 'Pengaturan',
        href: '/settings/profile',
        icon: Settings,
    },
]);

const activeItemStyles = 'bg-[#1C1A17] text-white shadow-sm dark:bg-[#F5F1EB] dark:text-[#1C1A17]';
</script>

<template>
    <div class="sticky top-0 z-40">
        <div class="border-b border-[#1C1A17]/[0.07] bg-[#FCFAF7]/90 backdrop-blur-xl dark:border-[#2a2a28] dark:bg-[#141413]/90">
            <div class="mx-auto flex h-16 w-full max-w-[1400px] items-center gap-3 px-4 md:px-6">
                <div class="lg:hidden">
                    <Sheet>
                        <SheetTrigger :as-child="true">
                            <Button
                                variant="ghost"
                                size="icon"
                                class="mr-1 h-9 w-9 rounded-xl hover:bg-[#F3ECE2] dark:hover:bg-white/5"
                            >
                                <Menu class="h-5 w-5" />
                            </Button>
                        </SheetTrigger>
                        <SheetContent side="left" class="w-[300px] border-r-[#1C1A17]/10 bg-[#FCFAF7] p-6 dark:border-[#2a2a28] dark:bg-[#141413]">
                            <SheetTitle class="sr-only">Navigation menu</SheetTitle>
                            <SheetHeader class="flex justify-start text-left">
                                <Link href="/dashboard" class="group">
                                    <AppLogo />
                                </Link>
                            </SheetHeader>
                            <div class="mt-8 flex h-full flex-1 flex-col justify-between space-y-6">
                                <nav class="-mx-2 space-y-1">
                                    <Link
                                        v-for="item in mainNavItems"
                                        :key="item.title"
                                        :href="item.href"
                                        class="flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-[#5A5550] transition hover:bg-[#F3ECE2] hover:text-[#1C1A17] dark:text-[#BDBBB7] dark:hover:bg-white/5 dark:hover:text-[#F5F1EB]"
                                        :class="whenCurrentUrl(item.href, activeItemStyles)"
                                    >
                                        <component v-if="item.icon" :is="item.icon" class="h-4 w-4" />
                                        {{ item.title }}
                                    </Link>
                                </nav>
                                <div class="rounded-2xl border border-[#C96B4F]/15 bg-[#FBEAE6]/60 p-4 dark:border-[#C96B4F]/20 dark:bg-[#C96B4F]/10">
                                    <p class="text-sm font-semibold text-[#7A3F2E] dark:text-[#F2CFC3]">Punya karya baru?</p>
                                    <p class="mt-1 text-xs leading-relaxed text-[#8A5A4A] dark:text-[#D8B9AE]">Tambahkan ke portofolio dan tampilkan ke publik.</p>
                                    <Link href="/dashboard#buat-karya" class="mt-3 inline-flex items-center gap-2 rounded-full bg-[#C96B4F] px-4 py-2 text-xs font-semibold text-white">
                                        <PlusSquare class="h-3.5 w-3.5" />
                                        Tambah karya
                                    </Link>
                                </div>
                            </div>
                        </SheetContent>
                    </Sheet>
                </div>

                <Link :href="dashboard()" class="group rounded-xl outline-none focus-visible:ring-2 focus-visible:ring-[#C96B4F]/30">
                    <AppLogo />
                </Link>

                <div class="hidden h-full lg:flex lg:flex-1 lg:items-center lg:justify-center">
                    <nav class="flex items-center gap-1 rounded-full border border-[#1C1A17]/[0.07] bg-white/70 p-1 shadow-[0_1px_2px_rgba(28,26,23,0.04)] dark:border-[#2f2f2d] dark:bg-white/[0.03]">
                        <Link
                            v-for="item in mainNavItems"
                            :key="item.title"
                            :href="item.href"
                            :class="[
                                'inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition',
                                isCurrentUrl(item.href)
                                    ? activeItemStyles
                                    : 'text-[#5A5550] hover:bg-[#F7F4EF] hover:text-[#1C1A17] dark:text-[#BDBBB7] dark:hover:bg-white/5 dark:hover:text-[#F5F1EB]',
                            ]"
                        >
                            <component v-if="item.icon" :is="item.icon" class="h-4 w-4" />
                            {{ item.title }}
                        </Link>
                    </nav>
                </div>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">
                    <Link
                        href="/dashboard#buat-karya"
                        class="hidden items-center gap-2 rounded-full bg-[#C96B4F] px-4 py-2 text-sm font-semibold text-white shadow-[0_6px_16px_rgba(201,107,79,0.2)] transition hover:bg-[#B85C42] md:inline-flex"
                    >
                        <PlusSquare class="h-4 w-4" />
                        Tambah karya
                    </Link>

                    <a
                        href="/"
                        class="hidden items-center gap-2 rounded-full border border-[#1C1A17]/12 px-4 py-2 text-sm font-medium text-[#4F4A45] transition hover:bg-[#F7F4EF] xl:inline-flex dark:border-[#3E3E3A] dark:text-[#D8D7D3] dark:hover:bg-white/5"
                    >
                        Lihat publik
                    </a>

                    <DropdownMenu v-if="user">
                        <DropdownMenuTrigger :as-child="true">
                            <Button
                                variant="ghost"
                                class="relative h-10 rounded-full border border-[#1C1A17]/10 bg-white/70 p-1 pr-3 hover:bg-[#F7F4EF] focus-within:ring-2 focus-within:ring-[#C96B4F]/30 dark:border-[#3E3E3A] dark:bg-white/[0.03] dark:hover:bg-white/5"
                            >
                                <div class="flex items-center gap-2">
                                    <Avatar class="size-8 overflow-hidden rounded-full">
                                        <AvatarImage
                                            v-if="user.avatar"
                                            :src="user.avatar"
                                            :alt="user.name"
                                        />
                                        <AvatarFallback class="rounded-full bg-[#F3ECE2] font-semibold text-[#7A5A4A] dark:bg-[#2a2520] dark:text-[#E0B08A]">
                                            {{ getInitials(user.name) }}
                                        </AvatarFallback>
                                    </Avatar>
                                    <span class="hidden max-w-[120px] truncate text-sm font-medium text-[#3A3632] sm:block dark:text-[#EDEDEC]">{{ user.name.split(' ')[0] }}</span>
                                </div>
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-56">
                            <UserMenuContent :user="user" />
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <Link
                        v-else
                        href="/login"
                        class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/12 px-4 py-2 text-sm font-medium text-[#4F4A45] dark:border-[#3E3E3A] dark:text-[#D8D7D3]"
                    >
                        <UserRound class="h-4 w-4" />
                        Masuk
                    </Link>
                </div>
            </div>
        </div>

        <div
            v-if="props.breadcrumbs.length > 1"
            class="border-b border-[#1C1A17]/[0.06] bg-[#FCFAF7]/70 dark:border-[#2a2a28] dark:bg-[#141413]/70"
        >
            <div class="mx-auto flex h-11 w-full max-w-[1400px] items-center justify-start px-4 text-[#7A746E] md:px-6 dark:text-[#A1A09A]">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </div>
        </div>
    </div>
</template>
