<script setup lang="ts">
import { Form, Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { login } from '@/routes';

type CommentItem = {
    id: number;
    body: string;
    created_at: string | null;
    created_at_iso: string | null;
    can_delete: boolean;
    user: { id: number; name: string };
};

type WorkDetail = {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    image_url: string | null;
    category: string;
    tags: string[];
    live_url: string | null;
    likes_count: number;
    comments_count: number;
    liked: boolean;
    published_at: string | null;
    is_owner: boolean;
    user: { id: number; name: string; joined_at: string | null };
};

type MoreWork = { id: number; title: string; slug: string; image_url: string | null; category: string };

const props = defineProps<{
    work: WorkDetail;
    comments: CommentItem[];
    moreWorks: MoreWork[];
    canInteract: boolean;
}>();

const page = usePage();
const authUser = computed(() => (page.props.auth as { user: { id: number; name: string } | null }).user);

function toggleLike(): void {
    if (!props.canInteract) {
        router.visit(login().url);
        return;
    }
    router.post(`/works/${props.work.slug}/like`, {}, { preserveScroll: true });
}

function deleteComment(commentId: number): void {
    if (!confirm('Hapus komentar ini?')) return;
    router.delete(`/works/${props.work.slug}/comments/${commentId}`, { preserveScroll: true });
}

function initials(name: string): string {
    return name.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0]?.toUpperCase()).join('');
}
</script>

<template>
    <Head :title="`${work.title} — ShowcaseID`">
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
                    <Link href="/" class="hidden rounded-full px-4 py-2.5 font-medium text-[#5A5550] transition hover:bg-[#1C1A17]/5 hover:text-[#1C1A17] sm:inline-flex dark:text-[#BDBBB7] dark:hover:bg-white/5 dark:hover:text-[#F5F1EB]">
                        <span class="mr-1.5" aria-hidden="true">←</span> Jelajah
                    </Link>
                    <Link v-if="authUser" href="/dashboard" class="rounded-full bg-[#1C1A17] px-5 py-2.5 font-medium text-[#F7F4EF] transition hover:bg-[#3A3632] dark:bg-[#F5F1EB] dark:text-[#1C1A17]">Dashboard</Link>
                    <Link v-else :href="login()" class="rounded-full bg-[#1C1A17] px-5 py-2.5 font-medium text-[#F7F4EF] transition hover:bg-[#3A3632] dark:bg-[#F5F1EB] dark:text-[#1C1A17]">Masuk</Link>
                </div>
            </div>
        </header>

        <main class="relative mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-12">
            <div class="mb-6">
                <Link href="/" class="inline-flex items-center gap-2 text-sm font-medium text-[#6B6560] transition hover:text-[#C96B4F] dark:text-[#A1A09A]">
                    <span aria-hidden="true">←</span> Kembali ke galeri
                </Link>
            </div>

            <div class="grid gap-8 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
                <div>
                    <div class="overflow-hidden rounded-[28px] border border-[#1C1A17]/[0.08] bg-[#EDE8E0] shadow-[0_10px_36px_rgba(28,26,23,0.07)] dark:border-[#2a2a28] dark:bg-[#1d1c1a]">
                        <img v-if="work.image_url" :src="work.image_url" :alt="work.title" class="max-h-[700px] w-full object-cover" />
                        <div v-else class="flex aspect-[4/3] items-end bg-gradient-to-br from-[#F3DCCB] via-[#F7EFE6] to-[#EBD8C8] p-10 dark:from-[#2a2520] dark:to-[#1f1f1e]">
                            <span class="font-['Instrument_Serif'] text-4xl text-[#1C1A17]/60 dark:text-[#F5F1EB]/40">{{ work.title }}</span>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-[#1C1A17] px-3 py-1 text-[11px] font-medium tracking-wide text-white uppercase dark:bg-[#F5F1EB] dark:text-[#1C1A17]">{{ work.category }}</span>
                                <span v-if="work.published_at" class="text-sm text-[#7A746E] dark:text-[#A1A09A]">Dipublikasikan {{ work.published_at }}</span>
                                <span v-else class="rounded-full bg-amber-100 px-3 py-1 text-[11px] font-medium text-amber-800 dark:bg-amber-950/40 dark:text-amber-300">Draft</span>
                            </div>
                            <h1 class="font-['Instrument_Serif'] text-4xl leading-tight tracking-tight text-balance text-[#1C1A17] sm:text-5xl dark:text-[#F5F1EB]">{{ work.title }}</h1>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <button @click="toggleLike" :class="['inline-flex items-center gap-2 rounded-full border px-5 py-2.5 text-sm font-medium transition', work.liked ? 'border-[#C96B4F]/30 bg-[#FBEAE6] text-[#C96B4F] dark:bg-[#C96B4F]/10' : 'border-[#1C1A17]/15 bg-white/80 text-[#3A3632] hover:border-[#C96B4F]/30 hover:text-[#C96B4F] dark:border-[#3E3E3A] dark:bg-[#181817] dark:text-[#D8D7D3]']">
                                <svg class="h-4 w-4" :fill="work.liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6.716-4.35-9.193-8.364C.82 9.505 1.2 6.15 3.64 3.86A5.52 5.52 0 0 1 7.5 2.5c1.67 0 3.23.73 4.5 1.94A6.17 6.17 0 0 1 16.5 2.5a5.52 5.52 0 0 1 3.86 1.36c2.44 2.29 2.82 5.645.833 8.776C18.716 16.65 12 21 12 21Z"/></svg>
                                <span>{{ work.liked ? 'Disukai' : 'Suka' }}</span>
                                <span class="ml-0.5 rounded-full bg-black/5 px-2 py-0.5 text-xs dark:bg-white/10">{{ work.likes_count }}</span>
                            </button>
                            <a v-if="work.live_url" :href="work.live_url" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/15 bg-white/80 px-5 py-2.5 text-sm font-medium text-[#3A3632] transition hover:bg-white dark:border-[#3E3E3A] dark:bg-[#181817] dark:text-[#D8D7D3] dark:hover:bg-white/5">
                                Lihat live
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H18m0 0v4.5M18 6l-7.5 7.5M6 7.5V18h10.5"/></svg>
                            </a>
                        </div>
                    </div>

                    <div class="mt-8 rounded-[24px] border border-[#1C1A17]/[0.07] bg-white/70 p-6 sm:p-7 dark:border-[#2a2a28] dark:bg-[#181817]">
                        <p class="text-xs font-semibold tracking-[0.16em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Tentang karya</p>
                        <p v-if="work.description" class="mt-4 max-w-3xl text-[15px] leading-8 whitespace-pre-line text-[#4F4A45] dark:text-[#CFCBC5]">{{ work.description }}</p>
                        <p v-else class="mt-4 text-sm leading-relaxed text-[#7A746E] dark:text-[#A1A09A]">Kreator belum menambahkan deskripsi untuk karya ini.</p>

                        <div v-if="work.tags.length" class="mt-6 flex flex-wrap gap-2 border-t border-[#1C1A17]/[0.07] pt-5 dark:border-[#2f2f2d]">
                            <span v-for="tag in work.tags" :key="tag" class="rounded-full bg-[#F3ECE2] px-3 py-1.5 text-xs font-medium text-[#6B5A4A] dark:bg-[#2a2520] dark:text-[#D4C4B0]">#{{ tag }}</span>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-[24px] border border-[#1C1A17]/[0.07] bg-white/75 p-6 shadow-[0_2px_10px_rgba(28,26,23,0.03)] dark:border-[#2a2a28] dark:bg-[#181817]">
                        <p class="text-xs font-semibold tracking-[0.16em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Kreator</p>
                        <div class="mt-5 flex items-center gap-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3ECE2] font-['Instrument_Sans'] text-lg font-semibold text-[#7A4B3A] dark:bg-[#2a2520] dark:text-[#E0B08A]">{{ initials(work.user.name) }}</div>
                            <div class="min-w-0">
                                <Link :href="`/creators/${work.user.id}`" class="block font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] transition hover:text-[#C96B4F] dark:text-[#F5F1EB]">{{ work.user.name }}</Link>
                                <p class="mt-0.5 text-sm text-[#7A746E] dark:text-[#A1A09A]">Bergabung {{ work.user.joined_at || 'baru saja' }}</p>
                            </div>
                        </div>
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-[#FBF8F3] p-3.5 dark:bg-[#1f1e1c]">
                                <p class="text-lg font-semibold text-[#1C1A17] dark:text-[#F5F1EB]">{{ work.likes_count }}</p>
                                <p class="text-[11px] text-[#7A746E] dark:text-[#A1A09A]">Suka</p>
                            </div>
                            <div class="rounded-2xl bg-[#FBF8F3] p-3.5 dark:bg-[#1f1e1c]">
                                <p class="text-lg font-semibold text-[#1C1A17] dark:text-[#F5F1EB]">{{ work.comments_count }}</p>
                                <p class="text-[11px] text-[#7A746E] dark:text-[#A1A09A]">Komentar</p>
                            </div>
                        </div>
                        <Link :href="`/creators/${work.user.id}`" class="mt-5 inline-flex w-full items-center justify-center rounded-full border border-[#1C1A17]/15 px-4 py-2.5 text-sm font-medium text-[#3A3632] transition hover:bg-[#FBF8F3] dark:border-[#3E3E3A] dark:text-[#D8D7D3] dark:hover:bg-white/5">Lihat portofolio</Link>
                    </div>

                    <div class="rounded-[24px] border border-[#1C1A17]/[0.07] bg-white/75 p-6 shadow-[0_2px_10px_rgba(28,26,23,0.03)] dark:border-[#2a2a28] dark:bg-[#181817]">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold tracking-[0.16em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Komentar</p>
                                <p class="mt-1 text-sm text-[#6B6560] dark:text-[#A1A09A]">Apresiasi dan masukan dari pengunjung.</p>
                            </div>
                            <span class="rounded-full bg-[#F3ECE2] px-2.5 py-1 text-xs font-semibold text-[#6B5A4A] dark:bg-[#2a2520] dark:text-[#D4C4B0]">{{ work.comments_count }}</span>
                        </div>

                        <div class="mt-5 space-y-5">
                            <div v-if="comments.length" class="space-y-5">
                                <article v-for="comment in comments" :key="comment.id" class="flex gap-3">
                                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F3ECE2] text-xs font-semibold text-[#7A5A45] dark:bg-[#2a2520] dark:text-[#E0B08A]">{{ initials(comment.user.name) }}</div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="text-sm font-medium text-[#1C1A17] dark:text-[#F5F1EB]">{{ comment.user.name }}</p>
                                                <p class="text-[11px] text-[#8A847E] dark:text-[#A1A09A]">{{ comment.created_at }}</p>
                                            </div>
                                            <button v-if="comment.can_delete" @click="deleteComment(comment.id)" class="text-xs text-[#A8A29D] transition hover:text-[#C96B4F]">Hapus</button>
                                        </div>
                                        <p class="mt-1.5 text-sm leading-relaxed whitespace-pre-line text-[#5A5550] dark:text-[#CFCBC5]">{{ comment.body }}</p>
                                    </div>
                                </article>
                            </div>
                            <div v-else class="rounded-2xl border border-dashed border-[#1C1A17]/12 bg-[#FBF8F3] px-4 py-6 text-center dark:border-[#3E3E3A] dark:bg-[#1d1c1a]">
                                <p class="text-sm font-medium text-[#4F4A45] dark:text-[#D8D7D3]">Belum ada komentar</p>
                                <p class="mt-1 text-xs leading-relaxed text-[#7A746E] dark:text-[#A1A09A]">Jadilah yang pertama memberi apresiasi.</p>
                            </div>

                            <div class="border-t border-[#1C1A17]/[0.08] pt-5 dark:border-[#2f2f2d]">
                                <Form v-if="canInteract" :action="`/works/${work.slug}/comments`" method="post" class="space-y-3" :reset-on-success="true" #default="{ errors, processing }">
                                    <label class="block">
                                        <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Tulis komentar</span>
                                        <textarea name="body" rows="3" required maxlength="1000" placeholder="Bagikan kesanmu tentang karya ini..." class="w-full rounded-2xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-3 text-sm outline-none ring-[#C96B4F]/20 transition placeholder:text-[#A8A29D] focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211] dark:text-[#F5F1EB]"></textarea>
                                    </label>
                                    <p v-if="errors.body" class="text-xs text-red-600">{{ errors.body }}</p>
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="text-[11px] text-[#8A847E] dark:text-[#A1A09A]">Sebagai {{ authUser?.name }}</p>
                                        <button type="submit" :disabled="processing" class="rounded-full bg-[#1C1A17] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#3A3632] disabled:opacity-60 dark:bg-[#F5F1EB] dark:text-[#1C1A17]">
                                            {{ processing ? 'Mengirim...' : 'Kirim' }}
                                        </button>
                                    </div>
                                </Form>
                                <div v-else class="rounded-2xl bg-[#FBF8F3] p-4 text-sm text-[#5A5550] dark:bg-[#1f1e1c] dark:text-[#CFCBC5]">
                                    <p class="font-medium text-[#3A3632] dark:text-[#F5F1EB]">Masuk untuk berinteraksi</p>
                                    <p class="mt-1 text-xs leading-relaxed text-[#7A746E] dark:text-[#A1A09A]">Berikan like dan tulis komentar untuk karya ini.</p>
                                    <Link :href="login()" class="mt-3 inline-flex rounded-full bg-[#C96B4F] px-4 py-2 text-sm font-medium text-white">Masuk</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            <section v-if="moreWorks.length" class="mt-14 border-t border-[#1C1A17]/10 pt-10 dark:border-[#2a2a28]">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.16em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Karya lainnya</p>
                        <h2 class="mt-2 font-['Instrument_Serif'] text-3xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">Dari {{ work.user.name }}</h2>
                    </div>
                    <Link :href="`/creators/${work.user.id}`" class="inline-flex items-center gap-2 text-sm font-medium text-[#C96B4F] hover:underline">Lihat semua <span aria-hidden="true">→</span></Link>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <Link v-for="item in moreWorks" :key="item.id" :href="`/works/${item.slug}`" class="group overflow-hidden rounded-[24px] border border-[#1C1A17]/[0.08] bg-white/75 transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(28,26,23,0.08)] dark:border-[#2a2a28] dark:bg-[#181817]">
                        <div class="aspect-[4/3] overflow-hidden bg-[#EFEAE3] dark:bg-[#242422]">
                            <img v-if="item.image_url" :src="item.image_url" :alt="item.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" />
                            <div v-else class="flex h-full items-end bg-gradient-to-br from-[#F3DCCB] to-[#F7EFE6] p-5 dark:from-[#2a2520] dark:to-[#1f1f1e]"><span class="font-['Instrument_Serif'] text-xl text-[#1C1A17]/65 dark:text-[#F5F1EB]/45">{{ item.title }}</span></div>
                        </div>
                        <div class="p-5">
                            <p class="text-[11px] font-medium tracking-wide text-[#8A847E] uppercase dark:text-[#A1A09A]">{{ item.category }}</p>
                            <p class="mt-1.5 font-['Instrument_Sans'] text-lg font-semibold tracking-tight text-[#1C1A17] transition group-hover:text-[#C96B4F] dark:text-[#F5F1EB]">{{ item.title }}</p>
                        </div>
                    </Link>
                </div>
            </section>
        </main>
    </div>
</template>
