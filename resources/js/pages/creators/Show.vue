<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { login } from '@/routes';

type WorkCard = {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    image_url: string | null;
    category: string;
    likes_count: number;
    comments_count: number;
    published_at: string | null;
};

const props = defineProps<{
    creator: { id: number; name: string; joined_at: string | null; works_count: number; likes_received: number };
    works: WorkCard[];
}>();

function initials(name: string): string {
    return name.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0]?.toUpperCase()).join('');
}
</script>

<template>
    <Head :title="`${creator.name} — ShowcaseID`">
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=instrument-serif:400" rel="stylesheet" />
    </Head>

    <div class="min-h-screen bg-[#F8F5F0] text-[#1C1A17] dark:bg-[#121211] dark:text-[#F5F1EB]">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-20 top-10 h-72 w-72 rounded-full bg-[#F0D9C8]/50 blur-3xl dark:bg-[#C96B4F]/[0.07]"></div>
            <div class="absolute right-0 top-0 h-80 w-80 rounded-full bg-[#DCEAE6]/50 blur-3xl dark:bg-transparent"></div>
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
                <div class="flex items-center gap-2 text-sm">
                    <Link href="/" class="hidden rounded-full px-4 py-2.5 font-medium text-[#5A5550] transition hover:bg-[#1C1A17]/5 hover:text-[#1C1A17] sm:inline-flex dark:text-[#BDBBB7] dark:hover:bg-white/5 dark:hover:text-[#F5F1EB]">Jelajah</Link>
                    <Link v-if="$page.props.auth.user" href="/dashboard" class="rounded-full bg-[#1C1A17] px-5 py-2.5 font-medium text-[#F7F4EF] transition hover:bg-[#3A3632] dark:bg-[#F5F1EB] dark:text-[#1C1A17]">Dashboard</Link>
                    <Link v-else :href="login()" class="rounded-full bg-[#1C1A17] px-5 py-2.5 font-medium text-[#F7F4EF] transition hover:bg-[#3A3632] dark:bg-[#F5F1EB] dark:text-[#1C1A17]">Masuk</Link>
                </div>
            </div>
        </header>

        <main class="relative mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
            <div class="mb-6">
                <Link href="/" class="inline-flex items-center gap-2 text-sm font-medium text-[#6B6560] transition hover:text-[#C96B4F] dark:text-[#A1A09A]">
                    <span aria-hidden="true">←</span> Kembali ke galeri
                </Link>
            </div>

            <section class="relative overflow-hidden rounded-[32px] border border-[#1C1A17]/[0.08] bg-white/75 p-7 shadow-[0_10px_36px_rgba(28,26,23,0.05)] backdrop-blur sm:p-10 dark:border-[#2a2a28] dark:bg-[#181817]">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#F3D8CF]/70 blur-3xl dark:bg-[#C96B4F]/10"></div>
                <div class="pointer-events-none absolute bottom-0 right-1/3 h-40 w-40 rounded-full bg-[#DCEAE6]/60 blur-2xl dark:bg-transparent"></div>
                <div class="relative flex flex-col gap-8 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-5">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-[24px] bg-[#F3ECE2] font-['Instrument_Serif'] text-3xl text-[#7A4B3A] shadow-sm ring-1 ring-[#1C1A17]/[0.05] dark:bg-[#2a2520] dark:text-[#E0B08A] dark:ring-white/5">
                            {{ initials(creator.name) }}
                        </div>
                        <div>
                            <p class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/10 bg-[#FBF8F3] px-3 py-1 text-[11px] font-semibold tracking-[0.16em] text-[#7A746E] uppercase dark:border-[#3E3E3A] dark:bg-white/5 dark:text-[#A1A09A]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#C96B4F]"></span>
                                Portofolio kreator
                            </p>
                            <h1 class="mt-3 font-['Instrument_Serif'] text-4xl tracking-tight text-[#1C1A17] sm:text-5xl dark:text-[#F5F1EB]">{{ creator.name }}</h1>
                            <p class="mt-2 text-sm text-[#6B6560] dark:text-[#A1A09A]">Bergabung sejak {{ creator.joined_at || 'baru saja' }} · membagikan karya terbaiknya di ShowcaseID.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:min-w-[280px]">
                        <div class="rounded-2xl border border-[#1C1A17]/[0.06] bg-[#FBF8F3] p-5 dark:border-[#2f2f2d] dark:bg-[#1f1e1c]">
                            <p class="font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">{{ creator.works_count }}</p>
                            <p class="mt-1 text-xs font-medium text-[#6B6560] dark:text-[#A1A09A]">Karya dipublikasi</p>
                        </div>
                        <div class="rounded-2xl border border-[#C96B4F]/10 bg-[#FBEAE6]/50 p-5 dark:border-[#C96B4F]/20 dark:bg-[#C96B4F]/[0.08]">
                            <p class="font-['Instrument_Serif'] text-3xl tracking-tight text-[#C96B4F]">{{ creator.likes_received }}</p>
                            <p class="mt-1 text-xs font-medium text-[#7A5A50] dark:text-[#D8B9AE]">Total apresiasi</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-12">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.16em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Karya</p>
                        <h2 class="mt-2 font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">Portofolio</h2>
                        <p class="mt-2 text-sm text-[#6B6560] dark:text-[#A1A09A]">Koleksi karya yang dipublikasikan oleh {{ creator.name }}.</p>
                    </div>
                    <span class="rounded-full bg-white/80 px-3 py-1.5 text-xs font-medium text-[#6B6560] ring-1 ring-[#1C1A17]/[0.07] dark:bg-white/5 dark:text-[#A1A09A] dark:ring-white/10">{{ works.length }} karya</span>
                </div>

                <div v-if="works.length" class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    <article v-for="work in works" :key="work.id" class="group overflow-hidden rounded-[28px] border border-[#1C1A17]/[0.08] bg-white/80 shadow-[0_2px_10px_rgba(28,26,23,0.03)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_44px_rgba(28,26,23,0.09)] dark:border-[#2a2a28] dark:bg-[#181817]">
                        <Link :href="`/works/${work.slug}`" class="block">
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#EFEAE3] dark:bg-[#242422]">
                                <img v-if="work.image_url" :src="work.image_url" :alt="work.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" />
                                <div v-else class="flex h-full items-end bg-gradient-to-br from-[#F3DCCB] via-[#F7EFE6] to-[#EBD8C8] p-6 dark:from-[#2a2520] dark:to-[#1f1f1e]">
                                    <span class="font-['Instrument_Serif'] text-2xl leading-tight text-[#1C1A17]/70 dark:text-[#F5F1EB]/45">{{ work.title }}</span>
                                </div>
                                <div class="absolute left-4 top-4">
                                    <span class="rounded-full bg-white/92 px-3 py-1 text-[11px] font-medium text-[#3A3632] shadow-sm backdrop-blur dark:bg-[#181817]/90 dark:text-[#EDEDEC]">{{ work.category }}</span>
                                </div>
                            </div>
                        </Link>
                        <div class="p-5">
                            <Link :href="`/works/${work.slug}`" class="block font-['Instrument_Sans'] text-lg font-semibold tracking-tight text-[#1C1A17] transition hover:text-[#C96B4F] dark:text-[#F5F1EB]">{{ work.title }}</Link>
                            <p v-if="work.description" class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">{{ work.description }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-[#1C1A17]/[0.07] pt-4 text-sm text-[#6B6560] dark:border-[#2f2f2d] dark:text-[#A1A09A]">
                                <div class="flex items-center gap-4">
                                    <span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4 text-[#C96B4F]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-6.716-4.35-9.193-8.364C.82 9.505 1.2 6.15 3.64 3.86A5.52 5.52 0 0 1 7.5 2.5c1.67 0 3.23.73 4.5 1.94A6.17 6.17 0 0 1 16.5 2.5a5.52 5.52 0 0 1 3.86 1.36c2.44 2.29 2.82 5.645.833 8.776C18.716 16.65 12 21 12 21Z"/></svg>{{ work.likes_count }}</span>
                                    <span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 7 2.2-3.3c.2-.3.5-.5.9-.5H18a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h.5V21Z"/></svg>{{ work.comments_count }}</span>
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
                    <h3 class="font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] dark:text-[#F5F1EB]">Belum ada karya publik</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Kreator ini belum mempublikasikan karya. Cek lagi nanti untuk update terbaru.</p>
                </div>
            </section>
        </main>
    </div>
</template>
