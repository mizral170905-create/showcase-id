<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { dashboard, login, register } from '@/routes';

type WorkCard = {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    image_url: string | null;
    category: string;
    tags: string[];
    likes_count: number;
    comments_count: number;
    published_at: string | null;
    user: { id: number; name: string };
};

type Paginated<T> = {
    data: T[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const props = defineProps<{
    works: Paginated<WorkCard>;
    filters: { search: string; category: string; sort: string };
    categories: string[];
    stats: { works: number; creators: number; likes: number };
    canRegister: boolean;
}>();

const search = ref(props.filters.search ?? '');
const category = ref(props.filters.category ?? '');
const sort = ref(props.filters.sort ?? 'latest');

let timer: number | undefined;
watch(search, () => {
    window.clearTimeout(timer);
    timer = window.setTimeout(applyFilters, 350);
});

function applyFilters(): void {
    router.get('/', {
        search: search.value || undefined,
        category: category.value || undefined,
        sort: sort.value !== 'latest' ? sort.value : undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function pickCategory(value: string): void {
    category.value = value === category.value ? '' : value;
    applyFilters();
}

function pickSort(value: string): void {
    sort.value = value;
    applyFilters();
}

function fallbackGradient(seed: number): string {
    const palettes = [
        'from-[#F3DCCB] via-[#F7EFE6] to-[#EBD8C8]',
        'from-[#DCEAE6] via-[#F2F7F5] to-[#D7E7E1]',
        'from-[#E4DDF2] via-[#F6F3FA] to-[#F0DFEA]',
        'from-[#E3ECD8] via-[#F5F8EF] to-[#EEE6C9]',
    ];
    return palettes[seed % palettes.length];
}

function initials(name: string): string {
    return name.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0]?.toUpperCase()).join('');
}
</script>

<template>
    <Head title="ShowcaseID — Pamerkan Karya Terbaikmu">
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=instrument-serif:400" rel="stylesheet" />
    </Head>

    <div class="min-h-screen bg-[#F8F5F0] text-[#1C1A17] dark:bg-[#121211] dark:text-[#F5F1EB]">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-24 -top-24 h-80 w-80 rounded-full bg-[#F0D9C8]/70 blur-3xl dark:bg-[#C96B4F]/10"></div>
            <div class="absolute right-0 top-40 h-[28rem] w-[28rem] rounded-full bg-[#DCEAE6]/70 blur-3xl dark:bg-[#7BA697]/[0.07]"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-[#F3E7C9]/50 blur-3xl dark:bg-transparent"></div>
        </div>

        <header class="sticky top-0 z-30 border-b border-[#1C1A17]/[0.07] bg-[#F8F5F0]/85 backdrop-blur-xl dark:border-[#2a2a28] dark:bg-[#121211]/85">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <Link href="/" class="group flex items-center gap-3">
                    <div class="relative shrink-0">
                        <div class="absolute -inset-1 rounded-2xl bg-[#C96B4F]/15 blur-md transition group-hover:bg-[#C96B4F]/25"></div>
                        <AppLogoIcon class="relative size-10 rounded-[14px] shadow-[0_8px_18px_rgba(201,107,79,0.24)] ring-1 ring-black/5" />
                    </div>
                    <div>
                        <p class="font-['Instrument_Sans'] text-lg font-semibold tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">Showcase<span class="text-[#C96B4F]">ID</span></p>
                        <p class="-mt-0.5 text-[11px] tracking-wide text-[#7A746E] dark:text-[#A1A09A]">Ruang karya kreator Indonesia</p>
                    </div>
                </Link>
                <nav class="flex items-center gap-2 text-sm">
                    <a href="#explore" class="hidden rounded-full px-4 py-2 font-medium text-[#5A5550] transition hover:bg-[#1C1A17]/5 hover:text-[#1C1A17] sm:inline-flex dark:text-[#BDBBB7] dark:hover:bg-white/5 dark:hover:text-[#F5F1EB]">Jelajah</a>
                    <Link v-if="$page.props.auth.user" :href="dashboard()" class="inline-flex items-center gap-2 rounded-full bg-[#1C1A17] px-5 py-2.5 font-medium text-[#F7F4EF] shadow-sm transition hover:bg-[#3A3632] dark:bg-[#F5F1EB] dark:text-[#1C1A17] dark:hover:bg-white">
                        <span>Dashboard</span>
                        <span aria-hidden="true">→</span>
                    </Link>
                    <template v-else>
                        <Link :href="login()" class="rounded-full px-4 py-2.5 font-medium text-[#3A3632] transition hover:bg-[#1C1A17]/5 dark:text-[#D8D7D3] dark:hover:bg-white/5">Masuk</Link>
                        <Link v-if="canRegister" :href="register()" class="inline-flex items-center gap-2 rounded-full bg-[#C96B4F] px-5 py-2.5 font-semibold text-white shadow-[0_8px_18px_rgba(201,107,79,0.22)] transition hover:-translate-y-px hover:bg-[#B85C42]">
                            Mulai gratis
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="relative mx-auto max-w-7xl px-5 pb-20 sm:px-8">
            <section class="grid gap-12 py-14 lg:grid-cols-[1.1fr_.9fr] lg:items-end lg:py-20">
                <div>
                    <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/10 bg-white/70 px-3.5 py-1.5 text-xs font-medium tracking-wide text-[#5A5550] shadow-sm backdrop-blur dark:border-[#3E3E3A] dark:bg-white/5 dark:text-[#D4C4B0]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#C96B4F]"></span>
                        Platform portofolio kreator Indonesia
                    </p>
                    <h1 class="max-w-3xl font-['Instrument_Serif'] text-5xl leading-[0.98] tracking-tight text-balance text-[#1C1A17] sm:text-6xl lg:text-7xl dark:text-[#F5F1EB]">
                        Tempat karya bagus
                        <span class="text-[#C96B4F]">ditemukan.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-relaxed text-[#5A5550] sm:text-lg dark:text-[#BDBBB7]">
                        ShowcaseID membantu kreator memamerkan karya, membangun portofolio, dan mendapat apresiasi lewat like & komentar — dalam satu ruang yang hangat dan fokus pada karya.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#explore" class="inline-flex items-center gap-2 rounded-full bg-[#1C1A17] px-6 py-3 text-sm font-semibold text-[#F7F4EF] shadow-sm transition hover:-translate-y-px hover:bg-[#3A3632] dark:bg-[#F5F1EB] dark:text-[#1C1A17]">
                            Jelajahi karya
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 9l6 6 6-6"/></svg>
                        </a>
                        <Link v-if="!$page.props.auth.user && canRegister" :href="register()" class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/15 bg-white/60 px-6 py-3 text-sm font-semibold text-[#1C1A17] transition hover:bg-white dark:border-[#3E3E3A] dark:bg-white/5 dark:text-[#F5F1EB] dark:hover:bg-white/10">
                            Mulai pamerkan karya
                        </Link>
                        <Link v-else-if="$page.props.auth.user" :href="dashboard()" class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/15 bg-white/60 px-6 py-3 text-sm font-semibold text-[#1C1A17] transition hover:bg-white dark:border-[#3E3E3A] dark:bg-white/5 dark:text-[#F5F1EB] dark:hover:bg-white/10">
                            Kelola portofoliomu
                        </Link>
                    </div>
                    <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-[#6B6560] dark:text-[#A1A09A]">
                        <div class="flex items-center gap-2">
                            <div class="flex -space-x-2">
                                <div class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-[#F8F5F0] bg-[#E9DDD0] text-[10px] font-semibold text-[#7A4B3A] dark:border-[#121211]">A</div>
                                <div class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-[#F8F5F0] bg-[#DCEAE6] text-[10px] font-semibold text-[#4F7A6A] dark:border-[#121211]">R</div>
                                <div class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-[#F8F5F0] bg-[#E4DDF2] text-[10px] font-semibold text-[#6A5A8A] dark:border-[#121211]">N</div>
                            </div>
                            <span>Dipakai kreator untuk tampil profesional</span>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -inset-3 rounded-[2rem] bg-gradient-to-br from-[#F3D8CF]/60 to-[#DCEAE6]/40 blur-2xl dark:from-[#C96B4F]/10 dark:to-transparent"></div>
                    <div class="relative grid grid-cols-3 gap-4 rounded-[28px] border border-[#1C1A17]/10 bg-white/75 p-6 shadow-[0_12px_40px_rgba(28,26,23,0.06)] backdrop-blur dark:border-[#2a2a28] dark:bg-[#181817]/90">
                        <div class="col-span-3 mb-1 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-[#1C1A17] dark:text-[#F5F1EB]">Komunitas yang tumbuh</p>
                                <p class="mt-0.5 text-xs text-[#7A746E] dark:text-[#A1A09A]">Karya nyata dari kreator ShowcaseID</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EAF3EE] px-2.5 py-1 text-[11px] font-medium text-[#3E7A5A] dark:bg-emerald-950/40 dark:text-emerald-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                live
                            </span>
                        </div>
                        <div class="rounded-2xl bg-[#FBF8F3] p-4 dark:bg-[#1f1e1c]">
                            <p class="font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">{{ stats.works }}</p>
                            <p class="mt-1 text-xs text-[#6B6560] dark:text-[#A1A09A]">Karya dipublikasi</p>
                        </div>
                        <div class="rounded-2xl bg-[#FBF8F3] p-4 dark:bg-[#1f1e1c]">
                            <p class="font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">{{ stats.creators }}</p>
                            <p class="mt-1 text-xs text-[#6B6560] dark:text-[#A1A09A]">Kreator aktif</p>
                        </div>
                        <div class="rounded-2xl bg-[#FBF8F3] p-4 dark:bg-[#1f1e1c]">
                            <p class="font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">{{ stats.likes }}</p>
                            <p class="mt-1 text-xs text-[#6B6560] dark:text-[#A1A09A]">Apresiasi diberikan</p>
                        </div>
                        <div class="col-span-3 mt-1 rounded-2xl border border-[#C96B4F]/10 bg-[#FBEAE6]/50 p-4 dark:border-[#C96B4F]/20 dark:bg-[#C96B4F]/[0.08]">
                            <p class="text-sm font-medium text-[#7A3F2E] dark:text-[#F2CFC3]">Dibuat untuk karya, bukan sekadar arsip.</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#8A6A60] dark:text-[#D8B9AE]">Untuk desainer, developer, ilustrator, dan kreator yang ingin karyanya dilihat.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="explore" class="scroll-mt-24">
                <div class="mb-6 flex flex-col gap-5 border-t border-[#1C1A17]/10 pt-10 md:flex-row md:items-end md:justify-between dark:border-[#2a2a28]">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.18em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Eksplorasi</p>
                        <h2 class="mt-2 font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] sm:text-4xl dark:text-[#F5F1EB]">Karya pilihan komunitas</h2>
                        <p class="mt-2 text-sm text-[#6B6560] dark:text-[#A1A09A]">Temukan inspirasi dari karya kreator yang sudah dipublikasikan.</p>
                    </div>
                    <div class="flex w-full flex-col gap-3 sm:flex-row md:w-auto">
                        <label class="relative block">
                            <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#8A847E]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.1-5.4a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                            </span>
                            <input v-model="search" type="search" placeholder="Cari karya, kreator, kategori..." class="w-full rounded-full border border-[#1C1A17]/12 bg-white/80 py-2.5 pr-4 pl-10 text-sm text-[#1C1A17] shadow-sm outline-none ring-[#C96B4F]/20 transition placeholder:text-[#A8A29D] focus:border-[#C96B4F]/40 focus:ring-4 sm:w-80 dark:border-[#3E3E3A] dark:bg-[#181817] dark:text-[#F5F1EB]" />
                        </label>
                        <div class="flex rounded-full border border-[#1C1A17]/12 bg-white/80 p-1 text-sm shadow-sm dark:border-[#3E3E3A] dark:bg-[#181817]">
                            <button @click="pickSort('latest')" :class="['rounded-full px-4 py-2 transition', sort === 'latest' ? 'bg-[#1C1A17] text-white dark:bg-[#F5F1EB] dark:text-[#1C1A17]' : 'text-[#5A5550] hover:text-[#1C1A17] dark:text-[#A1A09A] dark:hover:text-[#F5F1EB]']">Terbaru</button>
                            <button @click="pickSort('popular')" :class="['rounded-full px-4 py-2 transition', sort === 'popular' ? 'bg-[#1C1A17] text-white dark:bg-[#F5F1EB] dark:text-[#1C1A17]' : 'text-[#5A5550] hover:text-[#1C1A17] dark:text-[#A1A09A] dark:hover:text-[#F5F1EB]']">Terpopuler</button>
                        </div>
                    </div>
                </div>

                <div class="mb-8 flex flex-wrap gap-2">
                    <button @click="pickCategory('')" :class="['rounded-full border px-4 py-2 text-sm transition', category === '' ? 'border-[#1C1A17] bg-[#1C1A17] text-white dark:border-[#F5F1EB] dark:bg-[#F5F1EB] dark:text-[#1C1A17]' : 'border-[#1C1A17]/12 bg-white/70 text-[#5A5550] hover:border-[#1C1A17]/25 hover:text-[#1C1A17] dark:border-[#3E3E3A] dark:bg-[#181817] dark:text-[#A1A09A] dark:hover:text-[#F5F1EB]']">Semua</button>
                    <button v-for="cat in categories" :key="cat" @click="pickCategory(cat)" :class="['rounded-full border px-4 py-2 text-sm transition', category === cat ? 'border-[#1C1A17] bg-[#1C1A17] text-white dark:border-[#F5F1EB] dark:bg-[#F5F1EB] dark:text-[#1C1A17]' : 'border-[#1C1A17]/12 bg-white/70 text-[#5A5550] hover:border-[#1C1A17]/25 hover:text-[#1C1A17] dark:border-[#3E3E3A] dark:bg-[#181817] dark:text-[#A1A09A] dark:hover:text-[#F5F1EB]']">
                        {{ cat }}
                    </button>
                </div>

                <div v-if="works.data.length" class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    <article v-for="work in works.data" :key="work.id" class="group overflow-hidden rounded-[28px] border border-[#1C1A17]/[0.08] bg-white/80 shadow-[0_2px_10px_rgba(28,26,23,0.03)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_44px_rgba(28,26,23,0.09)] dark:border-[#2a2a28] dark:bg-[#181817]">
                        <Link :href="`/works/${work.slug}`" class="block">
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#EFEAE3] dark:bg-[#242422]">
                                <img v-if="work.image_url" :src="work.image_url" :alt="work.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" />
                                <div v-else :class="['flex h-full w-full items-end bg-gradient-to-br p-6', fallbackGradient(work.id)]">
                                    <span class="font-['Instrument_Serif'] text-2xl leading-tight text-[#1C1A17]/70">{{ work.title }}</span>
                                </div>
                                <div class="absolute inset-x-0 top-0 flex items-start justify-between p-4">
                                    <span class="rounded-full bg-white/92 px-3 py-1 text-[11px] font-medium text-[#3A3632] shadow-sm backdrop-blur dark:bg-[#181817]/90 dark:text-[#EDEDEC]">{{ work.category }}</span>
                                </div>
                            </div>
                        </Link>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <Link :href="`/works/${work.slug}`" class="block font-['Instrument_Sans'] text-lg font-semibold tracking-tight text-[#1C1A17] transition hover:text-[#C96B4F] dark:text-[#F5F1EB]">
                                        <span class="line-clamp-1">{{ work.title }}</span>
                                    </Link>
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-[#F3ECE2] text-[10px] font-semibold text-[#7A5A4A] dark:bg-[#2a2520] dark:text-[#E0B08A]">{{ initials(work.user.name) }}</div>
                                        <Link :href="`/creators/${work.user.id}`" class="truncate text-sm text-[#6B6560] transition hover:text-[#1C1A17] dark:text-[#A1A09A] dark:hover:text-[#F5F1EB]">{{ work.user.name }}</Link>
                                    </div>
                                </div>
                            </div>
                            <p v-if="work.description" class="mt-3 line-clamp-2 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">{{ work.description }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-[#1C1A17]/[0.07] pt-4 text-sm text-[#6B6560] dark:border-[#2f2f2d] dark:text-[#A1A09A]">
                                <div class="flex items-center gap-4">
                                    <span class="inline-flex items-center gap-1.5" title="Suka">
                                        <svg class="h-4 w-4 text-[#C96B4F]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-6.716-4.35-9.193-8.364C.82 9.505 1.2 6.15 3.64 3.86A5.52 5.52 0 0 1 7.5 2.5c1.67 0 3.23.73 4.5 1.94A6.17 6.17 0 0 1 16.5 2.5a5.52 5.52 0 0 1 3.86 1.36c2.44 2.29 2.82 5.645.833 8.776C18.716 16.65 12 21 12 21Z"/></svg>
                                        {{ work.likes_count }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5" title="Komentar">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 7 2.2-3.3c.2-.3.5-.5.9-.5H18a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h.5V21Z"/></svg>
                                        {{ work.comments_count }}
                                    </span>
                                </div>
                                <span class="text-xs text-[#8A847E] dark:text-[#8f8d89]">{{ work.published_at }}</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-else class="rounded-[28px] border border-dashed border-[#1C1A17]/20 bg-white/55 px-8 py-16 text-center dark:border-[#3E3E3A] dark:bg-[#181817]">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3ECE2] text-[#C96B4F] dark:bg-[#2a2520]">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z"/></svg>
                    </div>
                    <h3 class="font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] dark:text-[#F5F1EB]">Belum ada karya yang cocok</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Coba ubah kata kunci, pilih kategori lain, atau lihat semua karya terbaru dari komunitas.</p>
                    <button @click="search = ''; category = ''; sort = 'latest'; applyFilters()" class="mt-5 inline-flex rounded-full border border-[#1C1A17]/15 bg-white px-5 py-2.5 text-sm font-medium text-[#3A3632] transition hover:bg-[#FBF8F3] dark:border-[#3E3E3A] dark:bg-transparent dark:text-[#EDEDEC] dark:hover:bg-white/5">
                        Reset filter
                    </button>
                </div>

                <nav v-if="works.links.length > 3" class="mt-10 flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
                    <template v-for="(link, i) in works.links" :key="i">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            :class="['inline-flex min-w-10 items-center justify-center rounded-full px-3 py-2 text-sm transition', link.active ? 'bg-[#1C1A17] font-medium text-white dark:bg-[#F5F1EB] dark:text-[#1C1A17]' : 'border border-[#1C1A17]/10 bg-white/70 text-[#5A5550] hover:bg-white dark:border-[#3E3E3A] dark:bg-[#181817] dark:text-[#A1A09A]']"
                            v-html="link.label"
                        />
                        <span v-else class="px-2 text-sm text-[#A8A29D]" v-html="link.label"></span>
                    </template>
                </nav>
            </section>

            <section class="mt-20 rounded-[32px] border border-[#1C1A17]/[0.08] bg-[#1C1A17] px-6 py-10 text-[#F7F4EF] shadow-[0_16px_50px_rgba(28,26,23,0.16)] sm:px-10 sm:py-12 dark:border-[#3E3E3A] dark:bg-[#181817]">
                <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold tracking-[0.18em] text-[#D8C7B8] uppercase">Untuk kreator</p>
                        <h2 class="mt-3 font-['Instrument_Serif'] text-3xl tracking-tight sm:text-4xl">Punya karya yang layak dilihat?</h2>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-[#D7D1C8] sm:text-base">Bangun portofolio yang rapi, bagikan prosesmu, dan biarkan orang lain menemukan serta memberi apresiasi.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <Link v-if="!$page.props.auth.user && canRegister" :href="register()" class="inline-flex items-center gap-2 rounded-full bg-[#C96B4F] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#B85C42]">
                            Buat akun gratis
                            <span aria-hidden="true">→</span>
                        </Link>
                        <Link v-else-if="$page.props.auth.user" :href="dashboard()" class="inline-flex items-center gap-2 rounded-full bg-[#C96B4F] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#B85C42]">
                            Buka dashboard
                            <span aria-hidden="true">→</span>
                        </Link>
                        <a href="#explore" class="inline-flex items-center gap-2 rounded-full border border-white/20 px-6 py-3 text-sm font-medium text-[#F7F4EF] transition hover:bg-white/10">Lihat karya</a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="relative border-t border-[#1C1A17]/[0.08] bg-white/40 dark:border-[#2a2a28] dark:bg-[#141413]/60">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 py-8 sm:px-8 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <AppLogoIcon class="size-9 rounded-[12px] shadow-[0_6px_14px_rgba(201,107,79,0.2)] ring-1 ring-black/5" />
                    <div>
                        <p class="font-['Instrument_Sans'] text-sm font-semibold text-[#1C1A17] dark:text-[#F5F1EB]">Showcase<span class="text-[#C96B4F]">ID</span></p>
                        <p class="text-xs text-[#7A746E] dark:text-[#A1A09A]">Pamerkan karya. Bangun portofolio. Dapat apresiasi.</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-[#6B6560] dark:text-[#A1A09A]">
                    <a href="#explore" class="transition hover:text-[#1C1A17] dark:hover:text-[#F5F1EB]">Jelajah</a>
                    <Link v-if="!$page.props.auth.user" :href="login()" class="transition hover:text-[#1C1A17] dark:hover:text-[#F5F1EB]">Masuk</Link>
                    <Link v-if="!$page.props.auth.user && canRegister" :href="register()" class="transition hover:text-[#1C1A17] dark:hover:text-[#F5F1EB]">Daftar</Link>
                    <Link v-if="$page.props.auth.user" :href="dashboard()" class="transition hover:text-[#1C1A17] dark:hover:text-[#F5F1EB]">Dashboard</Link>
                </div>
            </div>
        </footer>
    </div>
</template>
