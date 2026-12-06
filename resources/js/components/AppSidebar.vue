<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Compass, LayoutGrid, PlusSquare, Settings, Sparkles } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupContent,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarSeparator,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();
const user = page.props.auth.user as { id: number; name: string } | null;

const mainNavItems: NavItem[] = [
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
        href: user ? `/creators/${user.id}` : '/',
        icon: Sparkles,
    },
];

const accountNavItems: NavItem[] = [
    {
        title: 'Pengaturan Profil',
        href: '/settings/profile',
        icon: Settings,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset" class="border-r border-sidebar-border/60">
        <SidebarHeader class="gap-3 p-3">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child class="rounded-xl">
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>

            <div class="rounded-xl border border-sidebar-border/70 bg-sidebar-accent/40 p-3 group-data-[collapsible=icon]:hidden">
                <p class="text-[11px] font-semibold tracking-[0.16em] text-muted-foreground uppercase">ShowcaseID</p>
                <p class="mt-2 text-sm font-medium leading-snug text-sidebar-foreground">Kelola portofolio dan tampilkan karya terbaikmu.</p>
                <a
                    href="/dashboard#buat-karya"
                    class="mt-3 inline-flex items-center gap-2 rounded-lg bg-sidebar-primary px-3 py-2 text-xs font-medium text-sidebar-primary-foreground transition hover:opacity-90"
                >
                    <PlusSquare class="size-3.5" />
                    Tambah karya
                </a>
            </div>
        </SidebarHeader>

        <SidebarContent class="gap-1">
            <NavMain :items="mainNavItems" label="Workspace" />
            <SidebarSeparator class="mx-2" />
            <NavMain :items="accountNavItems" label="Akun" />

            <SidebarGroup class="mt-auto px-2 pt-2 group-data-[collapsible=icon]:hidden">
                <SidebarGroupContent>
                    <div class="rounded-xl border border-dashed border-sidebar-border/80 bg-background/50 p-3">
                        <p class="text-xs font-medium text-sidebar-foreground">Tips cepat</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-muted-foreground">Gunakan cover yang tajam, judul jelas, dan deskripsi singkat agar karya lebih mudah ditemukan.</p>
                    </div>
                </SidebarGroupContent>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter class="gap-2 p-2">
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
