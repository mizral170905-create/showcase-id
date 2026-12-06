<script setup lang="ts">
import { Form, Head, router, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref, watch } from 'vue';
import { dashboard } from '@/routes';

type WorkItem = {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    image_url: string | null;
    category: string;
    tags: string[];
    live_url: string | null;
    published_at: string | null;
    is_published: boolean;
    likes_count: number;
    comments_count: number;
    created_at: string | null;
};

const props = defineProps<{
    myWorks: WorkItem[];
    stats: { total: number; published: number; likes: number; comments: number };
    categories: string[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
        ],
    },
});

const page = usePage();
const flash = computed(() => (page.props.flash as { success?: string } | undefined)?.success);
const userName = computed(() => (page.props.auth as { user: { name: string } | null }).user?.name ?? 'Kreator');
const userInitial = computed(() => userName.value.slice(0, 1).toUpperCase());
const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 11) return 'Selamat pagi';
    if (hour < 15) return 'Selamat siang';
    if (hour < 18) return 'Selamat sore';
    return 'Selamat malam';
});

const showForm = ref(props.myWorks.length === 0);
const editingId = ref<number | null>(null);

const createForm = reactive({
    title: '',
    description: '',
    category: '',
    tags: '',
    image_url: '',
    live_url: '',
    publish: true,
});

const editForm = reactive({
    title: '',
    description: '',
    category: '',
    tags: '',
    image_url: '',
    live_url: '',
    publish: false,
});

const createImageFile = ref<File | null>(null);
const createPreview = ref<string | null>(null);
const createImageError = ref(false);
const createFileName = ref('');

const editImageFile = ref<File | null>(null);
const editPreview = ref<string | null>(null);
const editImageError = ref(false);
const editFileName = ref('');

function revokePreview(url: string | null) {
    if (url && url.startsWith('blob:')) URL.revokeObjectURL(url);
}

function setCreateImageFile(file: File | null) {
    revokePreview(createPreview.value);
    createImageFile.value = file;
    createFileName.value = file?.name ?? '';
    createPreview.value = file ? URL.createObjectURL(file) : null;
    createImageError.value = false;
}

function setEditImageFile(file: File | null) {
    revokePreview(editPreview.value);
    editImageFile.value = file;
    editFileName.value = file?.name ?? '';
    editPreview.value = file ? URL.createObjectURL(file) : null;
    editImageError.value = false;
}

function onCreateImageChange(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    setCreateImageFile(file);
}

function onEditImageChange(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    setEditImageFile(file);
}

function clearCreateImage() {
    setCreateImageFile(null);
    createForm.image_url = '';
    createImageError.value = false;
}

function clearEditImage() {
    setEditImageFile(null);
    editForm.image_url = '';
    editImageError.value = false;
}

watch(() => createForm.image_url, () => {
    createImageError.value = false;
});

watch(() => editForm.image_url, () => {
    editImageError.value = false;
});

function openCreateForm() {
    showForm.value = true;
    requestAnimationFrame(() => {
        document.getElementById('buat-karya')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
}

function startEdit(work: WorkItem) {
    editingId.value = work.id;
    editForm.title = work.title;
    editForm.description = work.description ?? '';
    editForm.category = work.category;
    editForm.tags = work.tags.join(', ');
    editForm.image_url = work.image_url ?? '';
    editForm.live_url = work.live_url ?? '';
    editForm.publish = work.is_published;
    setEditImageFile(null);
}

function cancelEdit() {
    editingId.value = null;
    setEditImageFile(null);
}

function removeWork(work: WorkItem) {
    if (!confirm(`Hapus karya "${work.title}"?`)) return;
    router.delete(`/dashboard/works/${work.id}`);
}

const recentWorks = computed(() => props.myWorks.slice(0, 4));
const publishedRate = computed(() => props.stats.total ? Math.round((props.stats.published / props.stats.total) * 100) : 0);
const draftCount = computed(() => Math.max(props.stats.total - props.stats.published, 0));

const statCards = computed(() => [
    {
        label: 'Total karya',
        value: props.stats.total,
        note: props.stats.total ? `${props.stats.published} sudah dipublikasikan` : 'Mulai dari karya pertamamu',
        icon: 'folder',
        tint: 'bg-[#F3ECE2] text-[#8A5A3A] dark:bg-[#2a2520] dark:text-[#E0B08A]',
    },
    {
        label: 'Dipublikasikan',
        value: props.stats.published,
        note: props.stats.total ? `${publishedRate.value}% dari total karya` : 'Belum ada yang tayang',
        icon: 'globe',
        tint: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300',
    },
    {
        label: 'Total suka',
        value: props.stats.likes,
        note: 'Apresiasi dari pengunjung',
        icon: 'heart',
        tint: 'bg-rose-50 text-rose-600 dark:bg-rose-950/40 dark:text-rose-300',
    },
    {
        label: 'Komentar',
        value: props.stats.comments,
        note: 'Percakapan di karya kamu',
        icon: 'chat',
        tint: 'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300',
    },
]);
</script>

<template>
    <Head title="Dashboard - ShowcaseID" />

    <div class="min-h-full bg-[#F8F5F0] dark:bg-[#121211]">
        <div class="mx-auto flex w-full max-w-[1400px] flex-col gap-6 p-4 md:p-6 lg:p-8">
            <div v-if="flash" class="flex items-start gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50/90 px-4 py-3 text-sm text-emerald-800 shadow-sm dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300">
                <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white">✓</span>
                <span>{{ flash }}</span>
            </div>

            <section class="relative overflow-hidden rounded-[28px] border border-[#1C1A17]/[0.07] bg-white shadow-[0_1px_2px_rgba(28,26,23,0.04),0_12px_32px_rgba(28,26,23,0.04)] dark:border-[#2a2a28] dark:bg-[#181817]">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#F3D8CF]/70 blur-3xl dark:bg-[#C96B4F]/10"></div>
                <div class="pointer-events-none absolute -bottom-10 right-24 h-40 w-40 rounded-full bg-[#F3ECE2] blur-2xl dark:bg-white/[0.03]"></div>
                <div class="relative flex flex-col gap-8 p-6 lg:flex-row lg:items-end lg:justify-between lg:p-8">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/10 bg-[#FBF8F3] px-3 py-1 text-[11px] font-semibold tracking-[0.18em] text-[#7A5A4A] uppercase dark:border-[#3E3E3A] dark:bg-white/5 dark:text-[#D4C4B0]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#C96B4F]"></span>
                            Ruang kreator
                        </div>
                        <div class="mt-5 flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#1C1A17] font-['Instrument_Serif'] text-2xl text-[#F5F1EB] shadow-sm dark:bg-[#F5F1EB] dark:text-[#1C1A17]">
                                {{ userInitial }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[#8A847E] dark:text-[#A1A09A]">{{ greeting }},</p>
                                <h1 class="font-['Instrument_Serif'] text-3xl leading-tight tracking-tight text-[#1C1A17] sm:text-4xl dark:text-[#F5F1EB]">
                                    {{ userName }} <span class="ml-1 inline-block" aria-hidden="true">👋</span>
                                </h1>
                            </div>
                        </div>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-[#6B6560] sm:text-[15px] dark:text-[#A1A09A]">
                            Kelola karya, rapikan portofolio, dan lihat bagaimana orang memberi apresiasi pada proses kreatifmu.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <button @click="openCreateForm" class="inline-flex items-center gap-2 rounded-full bg-[#C96B4F] px-5 py-2.5 text-sm font-semibold text-white shadow-[0_6px_16px_rgba(201,107,79,0.25)] transition hover:-translate-y-px hover:bg-[#B85C42]">
                                <span class="text-base leading-none">+</span>
                                Tambah karya
                            </button>
                            <a href="/" class="inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/15 bg-white/70 px-5 py-2.5 text-sm font-medium text-[#3A3632] transition hover:bg-[#FBF8F3] dark:border-[#3E3E3A] dark:bg-transparent dark:text-[#EDEDEC] dark:hover:bg-white/5">
                                Lihat galeri publik
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:w-auto sm:min-w-[280px]">
                        <div class="rounded-2xl border border-[#1C1A17]/[0.07] bg-[#FBF8F3] p-4 dark:border-[#3E3E3A] dark:bg-[#1f1e1c]">
                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Published</p>
                            <p class="mt-2 font-['Instrument_Serif'] text-3xl text-[#1C1A17] dark:text-[#F5F1EB]">{{ stats.published }}</p>
                            <p class="mt-1 text-xs text-[#7A746E] dark:text-[#A1A09A]">karya tayang</p>
                        </div>
                        <div class="rounded-2xl border border-[#1C1A17]/[0.07] bg-[#FBF8F3] p-4 dark:border-[#3E3E3A] dark:bg-[#1f1e1c]">
                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8A847E] uppercase dark:text-[#A1A09A]">Draft</p>
                            <p class="mt-2 font-['Instrument_Serif'] text-3xl text-[#1C1A17] dark:text-[#F5F1EB]">{{ draftCount }}</p>
                            <p class="mt-1 text-xs text-[#7A746E] dark:text-[#A1A09A]">perlu dirapikan</p>
                        </div>
                        <div class="col-span-2 rounded-2xl border border-[#C96B4F]/15 bg-[#FBEAE6]/60 p-4 dark:border-[#C96B4F]/20 dark:bg-[#C96B4F]/[0.08]">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-[#7A3F2E] dark:text-[#F2CFC3]">Progress portofolio</p>
                                <p class="text-sm font-semibold text-[#C96B4F]">{{ publishedRate }}%</p>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/80 dark:bg-white/10">
                                <div class="h-full rounded-full bg-[#C96B4F] transition-all" :style="{ width: `${publishedRate}%` }"></div>
                            </div>
                            <p class="mt-2 text-xs text-[#8A5A4A] dark:text-[#D8B9AE]">{{ stats.published }} dari {{ stats.total }} karya sudah dipublikasikan.</p>
                        </div>
                    </div>
                </div>
            </section>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div v-for="card in statCards" :key="card.label" class="group rounded-2xl border border-[#1C1A17]/[0.07] bg-white p-5 shadow-[0_1px_2px_rgba(28,26,23,0.03)] transition hover:-translate-y-0.5 hover:shadow-[0_8px_24px_rgba(28,26,23,0.06)] dark:border-[#2a2a28] dark:bg-[#181817]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-[#6B6560] dark:text-[#A1A09A]">{{ card.label }}</p>
                            <p class="mt-3 font-['Instrument_Serif'] text-4xl tracking-tight text-[#1C1A17] dark:text-[#F5F1EB]">{{ card.value }}</p>
                        </div>
                        <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-xl', card.tint]">
                            <svg v-if="card.icon === 'folder'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7.5A1.5 1.5 0 0 1 4.5 6h4l1.5 2H19.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10Z"/></svg>
                            <svg v-else-if="card.icon === 'globe'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M4 12h16M12 4c2.5 2.2 4 4.9 4 8s-1.5 5.8-4 8c-2.5-2.2-4-4.9-4-8s1.5-5.8 4-8Z"/></svg>
                            <svg v-else-if="card.icon === 'heart'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 19.5 4.9 13A4.5 4.5 0 0 1 11 6.7l1 1 1-1a4.5 4.5 0 1 1 6.1 6.3L12 19.5Z"/></svg>
                            <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 6.5h14v9H8l-3 3v-12Z"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-[#7A746E] dark:text-[#A1A09A]">{{ card.note }}</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)]">
                <section id="buat-karya" class="overflow-hidden rounded-[24px] border border-[#1C1A17]/[0.07] bg-white shadow-[0_1px_2px_rgba(28,26,23,0.03)] dark:border-[#2a2a28] dark:bg-[#181817]">
                    <div class="flex flex-col gap-4 border-b border-[#1C1A17]/[0.07] px-6 py-5 sm:flex-row sm:items-start sm:justify-between dark:border-[#2a2a28]">
                        <div class="flex items-start gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F3ECE2] text-[#8A5A3A] dark:bg-[#2a2520] dark:text-[#E0B08A]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
                            </div>
                            <div>
                                <h2 class="font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] dark:text-[#EDEDEC]">{{ showForm ? 'Tambah karya baru' : 'Kelola karya' }}</h2>
                                <p class="mt-1 text-sm text-[#6B6560] dark:text-[#A1A09A]">{{ showForm ? 'Lengkapi detail karya agar portofoliomu makin menarik.' : 'Buat karya baru atau perbarui karya yang sudah ada.' }}</p>
                            </div>
                        </div>
                        <button v-if="!showForm" @click="openCreateForm" class="inline-flex items-center justify-center rounded-full border border-[#1C1A17]/15 px-4 py-2 text-sm font-medium text-[#3A3632] transition hover:bg-[#FBF8F3] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:bg-white/5">
                            Buka form
                        </button>
                    </div>

                    <div v-if="showForm" class="p-6">
                        <Form action="/dashboard/works" method="post" class="grid gap-4 md:grid-cols-2" :reset-on-success="true" @success="showForm = false; clearCreateImage()" #default="{ errors, processing }">
                            <label class="block md:col-span-2">
                                <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Judul karya <span class="text-[#C96B4F]">*</span></span>
                                <input name="title" v-model="createForm.title" required maxlength="120" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" placeholder="Contoh: Redesign Aplikasi Kopi Lokal" />
                                <p v-if="errors.title" class="mt-1 text-xs text-red-600">{{ errors.title }}</p>
                            </label>
                            <label class="block md:col-span-2">
                                <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Deskripsi</span>
                                <textarea name="description" v-model="createForm.description" rows="4" maxlength="5000" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm leading-relaxed outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" placeholder="Ceritakan proses, tujuan, dan hasil karya ini..."></textarea>
                                <p v-if="errors.description" class="mt-1 text-xs text-red-600">{{ errors.description }}</p>
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Kategori <span class="text-[#C96B4F]">*</span></span>
                                <input name="category" v-model="createForm.category" required list="category-options" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" placeholder="UI/UX" />
                                <datalist id="category-options">
                                    <option v-for="cat in categories" :key="cat" :value="cat" />
                                </datalist>
                                <p v-if="errors.category" class="mt-1 text-xs text-red-600">{{ errors.category }}</p>
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Tag <span class="font-normal text-[#8A847E]">(pisahkan koma)</span></span>
                                <input name="tags" v-model="createForm.tags" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" placeholder="laravel, vue, branding" />
                            </label>

                            <div class="md:col-span-2 grid gap-4 rounded-2xl border border-[#1C1A17]/10 bg-[#FCFAF7]/70 p-4 dark:border-[#3E3E3A] dark:bg-[#111110]">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Cover karya</p>
                                        <p class="mt-1 text-xs text-[#6B6560] dark:text-[#A1A09A]">Unggah gambar dari perangkat kamu. Pratinjau akan muncul sebelum disimpan.</p>
                                    </div>
                                    <button type="button" v-if="createPreview || createForm.image_url" @click="clearCreateImage" class="text-xs font-medium text-[#C96B4F] hover:underline">Hapus cover</button>
                                </div>
                                <div class="grid gap-4 md:grid-cols-[180px_minmax(0,1fr)]">
                                    <div class="overflow-hidden rounded-xl border border-[#1C1A17]/10 bg-[#EFEAE3] dark:border-[#3E3E3A] dark:bg-[#1f1f1e]">
                                        <div class="aspect-[4/3] w-full">
                                            <img v-if="(createPreview || createForm.image_url) && !createImageError" :src="createPreview || createForm.image_url" alt="Pratinjau cover" class="h-full w-full object-cover" @error="createImageError = true" />
                                            <div v-else class="flex h-full items-center justify-center p-4 text-center text-xs leading-relaxed text-[#8A847E]">
                                                {{ createImageError ? 'Gambar tidak bisa dimuat.' : 'Pratinjau cover akan tampil di sini.' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid gap-4 content-start">
                                        <label class="block">
                                            <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Unggah dari folder</span>
                                            <input name="image" type="file" accept="image/png,image/jpeg,image/webp,image/gif" @change="onCreateImageChange" class="block w-full rounded-xl border border-[#1C1A17]/15 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#1C1A17] file:px-3 file:py-2 file:text-xs file:font-medium file:text-white hover:file:bg-[#3A3632] dark:border-[#3E3E3A] dark:bg-[#121211] dark:file:bg-[#eeeeec] dark:file:text-[#1C1C1A]" />
                                            <p class="mt-2 text-[11px] leading-relaxed text-[#8A847E]">JPG, PNG, WEBP, atau GIF. Maks 5MB. <span v-if="createFileName" class="font-medium text-[#5A5550] dark:text-[#A1A09A]">Dipilih: {{ createFileName }}</span></p>
                                            <p v-if="errors.image" class="mt-1 text-xs text-red-600">{{ errors.image }}</p>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <label class="block md:col-span-2">
                                <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">URL live/demo</span>
                                <input name="live_url" v-model="createForm.live_url" type="url" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" placeholder="https://..." />
                                <p v-if="errors.live_url" class="mt-1 text-xs text-red-600">{{ errors.live_url }}</p>
                            </label>
                            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#1C1A17]/10 pt-4 md:col-span-2 dark:border-[#3E3E3A]">
                                <label class="inline-flex items-center gap-2 text-sm text-[#4F4A45] dark:text-[#A1A09A]">
                                    <input type="checkbox" name="publish" value="1" v-model="createForm.publish" class="rounded border-[#1C1A17]/25 text-[#C96B4F] focus:ring-[#C96B4F]/30" />
                                    Publikasikan langsung
                                </label>
                                <div class="flex items-center gap-3">
                                    <button type="button" @click="showForm = false" class="rounded-full px-4 py-2 text-sm font-medium text-[#6B6560] transition hover:text-[#1C1A17] dark:text-[#A1A09A] dark:hover:text-[#EDEDEC]">Batal</button>
                                    <button type="submit" :disabled="processing" class="rounded-full bg-[#C96B4F] px-6 py-2.5 text-sm font-semibold text-white shadow-[0_6px_16px_rgba(201,107,79,0.2)] transition hover:bg-[#B85C42] disabled:opacity-60">
                                        {{ processing ? 'Menyimpan...' : 'Simpan karya' }}
                                    </button>
                                </div>
                            </div>
                        </Form>
                    </div>
                    <div v-else class="p-6">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-[#1C1A17]/[0.06] bg-[#FBF8F3] p-4 dark:border-[#2f2f2d] dark:bg-[#1d1c1a]">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-sm font-semibold text-[#C96B4F] shadow-sm dark:bg-[#2a2a28]">1</div>
                                <p class="mt-3 text-sm font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Tambah karya</p>
                                <p class="mt-1 text-xs leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Isi judul, cover, kategori, dan link demo.</p>
                            </div>
                            <div class="rounded-2xl border border-[#1C1A17]/[0.06] bg-[#FBF8F3] p-4 dark:border-[#2f2f2d] dark:bg-[#1d1c1a]">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-sm font-semibold text-[#C96B4F] shadow-sm dark:bg-[#2a2a28]">2</div>
                                <p class="mt-3 text-sm font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Publikasikan</p>
                                <p class="mt-1 text-xs leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Karya published langsung tampil di galeri.</p>
                            </div>
                            <div class="rounded-2xl border border-[#1C1A17]/[0.06] bg-[#FBF8F3] p-4 dark:border-[#2f2f2d] dark:bg-[#1d1c1a]">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-sm font-semibold text-[#C96B4F] shadow-sm dark:bg-[#2a2a28]">3</div>
                                <p class="mt-3 text-sm font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Dapat apresiasi</p>
                                <p class="mt-1 text-xs leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Pantau like dan komentar dari pengunjung.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <div class="rounded-[24px] border border-[#1C1A17]/[0.07] bg-white p-6 shadow-[0_1px_2px_rgba(28,26,23,0.03)] dark:border-[#2a2a28] dark:bg-[#181817]">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] dark:text-[#EDEDEC]">Aktivitas terbaru</h2>
                                <p class="mt-1 text-xs text-[#7A746E] dark:text-[#A1A09A]">Karya terakhir yang kamu kelola.</p>
                            </div>
                            <span class="rounded-full bg-[#F3ECE2] px-2.5 py-1 text-[11px] font-semibold text-[#6B5A4A] dark:bg-[#2a2520] dark:text-[#D4C4B0]">{{ recentWorks.length }}</span>
                        </div>
                        <div v-if="recentWorks.length" class="mt-5 space-y-2">
                            <a v-for="work in recentWorks" :key="work.id" :href="`/works/${work.slug}`" class="group flex items-start gap-3 rounded-xl p-2.5 -mx-2 transition hover:bg-[#FBF8F3] dark:hover:bg-white/[0.03]">
                                <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#F3ECE2] text-xs font-semibold text-[#8A5A3A] dark:bg-[#2a2520] dark:text-[#E0B08A]">
                                    <img v-if="work.image_url" :src="work.image_url" :alt="work.title" class="h-full w-full object-cover" loading="lazy" />
                                    <span v-else>{{ work.title.slice(0, 1).toUpperCase() }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="truncate text-sm font-medium text-[#1C1A17] group-hover:text-[#C96B4F] dark:text-[#EDEDEC]">{{ work.title }}</p>
                                        <span :class="['h-1.5 w-1.5 shrink-0 rounded-full', work.is_published ? 'bg-emerald-500' : 'bg-amber-400']"></span>
                                    </div>
                                    <p class="mt-1 text-xs text-[#7A746E] dark:text-[#A1A09A]">{{ work.likes_count }} suka · {{ work.comments_count }} komentar</p>
                                </div>
                                <span class="mt-1 text-[#B8B2AC] transition group-hover:translate-x-0.5 dark:text-[#6f6f6c]">→</span>
                            </a>
                        </div>
                        <div v-else class="mt-5 rounded-2xl border border-dashed border-[#1C1A17]/15 bg-[#FBF8F3] px-4 py-6 text-center dark:border-[#3E3E3A] dark:bg-[#1d1c1a]">
                            <p class="text-sm font-medium text-[#4F4A45] dark:text-[#D8D7D3]">Belum ada aktivitas</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#7A746E] dark:text-[#A1A09A]">Karya yang kamu buat akan muncul di sini.</p>
                        </div>
                    </div>

                    <div class="rounded-[24px] border border-[#C96B4F]/15 bg-gradient-to-br from-[#FBEAE6] to-[#FBF6F2] p-6 dark:border-[#C96B4F]/20 dark:from-[#2a1f1c] dark:to-[#1c1917]">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white/80 text-[#C96B4F] shadow-sm dark:bg-white/10">✦</span>
                            <p class="text-sm font-semibold text-[#7A3F2E] dark:text-[#F2CFC3]">Biar portofolio makin dilirik</p>
                        </div>
                        <ul class="mt-4 space-y-3 text-xs leading-relaxed text-[#7A5A50] dark:text-[#E7C8BE]">
                            <li class="flex gap-2"><span class="mt-0.5 text-[#C96B4F]">•</span><span>Pakai judul yang jelas dan spesifik.</span></li>
                            <li class="flex gap-2"><span class="mt-0.5 text-[#C96B4F]">•</span><span>Isi deskripsi singkat: masalah, proses, hasil.</span></li>
                            <li class="flex gap-2"><span class="mt-0.5 text-[#C96B4F]">•</span><span>Tambahkan cover dan link live/demo.</span></li>
                        </ul>
                    </div>
                </aside>
            </div>

            <section class="overflow-hidden rounded-[24px] border border-[#1C1A17]/[0.07] bg-white shadow-[0_1px_2px_rgba(28,26,23,0.03)] dark:border-[#2a2a28] dark:bg-[#181817]">
                <div class="flex flex-col gap-3 border-b border-[#1C1A17]/[0.07] px-6 py-5 sm:flex-row sm:items-end sm:justify-between dark:border-[#2a2a28]">
                    <div>
                        <h2 class="font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] dark:text-[#EDEDEC]">Daftar karya</h2>
                        <p class="mt-1 text-sm text-[#6B6560] dark:text-[#A1A09A]">Semua karya yang kamu miliki, termasuk draft.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-[#FBF8F3] px-3 py-1 text-xs font-medium text-[#6B6560] ring-1 ring-[#1C1A17]/[0.06] dark:bg-white/5 dark:text-[#A1A09A] dark:ring-white/10">{{ myWorks.length }} item</span>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-600/10 dark:bg-emerald-950/30 dark:text-emerald-300 dark:ring-emerald-400/20">{{ stats.published }} published</span>
                    </div>
                </div>

                <div v-if="myWorks.length" class="divide-y divide-[#1C1A17]/[0.06] dark:divide-[#2a2a28]">
                    <article v-for="work in myWorks" :key="work.id" class="p-5 transition hover:bg-[#FCFAF7] sm:p-6 dark:hover:bg-white/[0.015]">
                        <div v-if="editingId === work.id" class="space-y-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Edit karya</h3>
                                    <p class="mt-0.5 text-xs text-[#7A746E] dark:text-[#A1A09A]">Perbarui detail karya kamu.</p>
                                </div>
                                <button @click="cancelEdit" class="rounded-full border border-[#1C1A17]/10 px-3 py-1.5 text-sm text-[#6B6560] transition hover:bg-[#FBF8F3] hover:text-[#1C1A17] dark:border-[#3E3E3A] dark:text-[#A1A09A] dark:hover:bg-white/5">Batal</button>
                            </div>
                            <Form :action="`/dashboard/works/${work.id}`" method="post" class="grid gap-4 md:grid-cols-2" @success="cancelEdit" #default="{ errors, processing }">
                                <input type="hidden" name="_method" value="put" />
                                <label class="block md:col-span-2">
                                    <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Judul <span class="text-[#C96B4F]">*</span></span>
                                    <input name="title" v-model="editForm.title" required maxlength="120" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" />
                                    <p v-if="errors.title" class="mt-1 text-xs text-red-600">{{ errors.title }}</p>
                                </label>
                                <label class="block md:col-span-2">
                                    <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Deskripsi</span>
                                    <textarea name="description" v-model="editForm.description" rows="3" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]"></textarea>
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Kategori <span class="text-[#C96B4F]">*</span></span>
                                    <input name="category" v-model="editForm.category" required list="category-options" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" />
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Tag</span>
                                    <input name="tags" v-model="editForm.tags" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" />
                                </label>

                                <div class="md:col-span-2 grid gap-4 rounded-2xl border border-[#1C1A17]/10 bg-[#FCFAF7]/70 p-4 dark:border-[#3E3E3A] dark:bg-[#111110]">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Cover karya</p>
                                            <p class="mt-1 text-xs text-[#6B6560] dark:text-[#A1A09A]">Ganti cover dengan mengunggah file baru dari perangkat kamu.</p>
                                        </div>
                                        <button type="button" v-if="editPreview || editForm.image_url" @click="clearEditImage" class="text-xs font-medium text-[#C96B4F] hover:underline">Hapus cover</button>
                                    </div>
                                    <div class="grid gap-4 md:grid-cols-[180px_minmax(0,1fr)]">
                                        <div class="overflow-hidden rounded-xl border border-[#1C1A17]/10 bg-[#EFEAE3] dark:border-[#3E3E3A] dark:bg-[#1f1f1e]">
                                            <div class="aspect-[4/3] w-full">
                                                <img v-if="(editPreview || editForm.image_url) && !editImageError" :src="editPreview || editForm.image_url" alt="Pratinjau cover" class="h-full w-full object-cover" @error="editImageError = true" />
                                                <div v-else class="flex h-full items-center justify-center p-4 text-center text-xs leading-relaxed text-[#8A847E]">
                                                    {{ editImageError ? 'Gambar tidak bisa dimuat.' : 'Pratinjau cover akan tampil di sini.' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid gap-4 content-start">
                                            <label class="block">
                                                <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">Unggah dari folder</span>
                                                <input name="image" type="file" accept="image/png,image/jpeg,image/webp,image/gif" @change="onEditImageChange" class="block w-full rounded-xl border border-[#1C1A17]/15 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#1C1A17] file:px-3 file:py-2 file:text-xs file:font-medium file:text-white hover:file:bg-[#3A3632] dark:border-[#3E3E3A] dark:bg-[#121211] dark:file:bg-[#eeeeec] dark:file:text-[#1C1C1A]" />
                                                <p class="mt-2 text-[11px] leading-relaxed text-[#8A847E]">JPG, PNG, WEBP, atau GIF. Maks 5MB. <span v-if="editFileName" class="font-medium text-[#5A5550] dark:text-[#A1A09A]">Dipilih: {{ editFileName }}</span></p>
                                                <p v-if="errors.image" class="mt-1 text-xs text-red-600">{{ errors.image }}</p>
                                            </label>
                                            <input type="hidden" name="remove_image" :value="(!editPreview && !editForm.image_url) ? '1' : '0'" />
                                        </div>
                                    </div>
                                </div>

                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-[#3A3632] dark:text-[#D8D7D3]">URL live/demo</span>
                                    <input name="live_url" v-model="editForm.live_url" type="url" class="w-full rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-2.5 text-sm outline-none ring-[#C96B4F]/20 transition focus:border-[#C96B4F]/40 focus:ring-4 dark:border-[#3E3E3A] dark:bg-[#121211]" />
                                </label>
                                <div class="flex flex-wrap items-center justify-between gap-4 md:col-span-2">
                                    <label class="inline-flex items-center gap-2 text-sm text-[#4F4A45] dark:text-[#A1A09A]">
                                        <input type="checkbox" name="publish" value="1" v-model="editForm.publish" class="rounded border-[#1C1A17]/25 text-[#C96B4F] focus:ring-[#C96B4F]/30" />
                                        Publikasikan
                                    </label>
                                    <button type="submit" :disabled="processing" class="rounded-full bg-[#1C1A17] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#3A3632] disabled:opacity-60 dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white">
                                        {{ processing ? 'Menyimpan...' : 'Simpan perubahan' }}
                                    </button>
                                </div>
                            </Form>
                        </div>

                        <div v-else class="flex flex-col gap-4 md:flex-row md:items-start">
                            <a :href="`/works/${work.slug}`" class="group/img relative h-32 w-full shrink-0 overflow-hidden rounded-2xl bg-[#EFEAE3] md:w-48 dark:bg-[#2a2a28]">
                                <img v-if="work.image_url" :src="work.image_url" :alt="work.title" class="h-full w-full object-cover transition duration-300 group-hover/img:scale-[1.02]" loading="lazy" />
                                <div v-else class="flex h-full items-center justify-center bg-gradient-to-br from-[#F3ECE2] to-[#E8DDD0] px-4 text-center dark:from-[#2a2520] dark:to-[#1f1f1e]">
                                    <span class="font-['Instrument_Serif'] text-2xl text-[#B8A898] dark:text-[#6f6a64]">{{ work.title.slice(0, 1).toUpperCase() }}</span>
                                </div>
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a :href="`/works/${work.slug}`" class="font-['Instrument_Sans'] text-lg font-semibold tracking-tight text-[#1C1A17] transition hover:text-[#C96B4F] dark:text-[#EDEDEC]">{{ work.title }}</a>
                                            <span :class="['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium', work.is_published ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/10 dark:bg-emerald-950/40 dark:text-emerald-300 dark:ring-emerald-400/20' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-400/20']">
                                                <span :class="['h-1.5 w-1.5 rounded-full', work.is_published ? 'bg-emerald-500' : 'bg-amber-400']"></span>
                                                {{ work.is_published ? 'Published' : 'Draft' }}
                                            </span>
                                            <span class="rounded-full bg-[#F3ECE2] px-2.5 py-1 text-[11px] font-medium text-[#6B5A4A] dark:bg-[#2a2520] dark:text-[#D4C4B0]">{{ work.category }}</span>
                                        </div>
                                        <p v-if="work.description" class="mt-2 line-clamp-2 max-w-2xl text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">{{ work.description }}</p>
                                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-[#7A746E] dark:text-[#A1A09A]">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-3.5 w-3.5 text-[#C96B4F]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21 3.9 13.6a5 5 0 1 1 6.8-7.3l1.3 1.2 1.3-1.2a5 5 0 1 1 6.8 7.3L12 21Z"/></svg>
                                                {{ work.likes_count }} suka
                                            </span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 6.5h14v9H8l-3 3v-12Z"/></svg>
                                                {{ work.comments_count }} komentar
                                            </span>
                                            <span v-if="work.tags.length" class="text-[#8A847E]">#{{ work.tags.slice(0, 3).join(' #') }}</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a :href="`/works/${work.slug}`" class="rounded-full border border-[#1C1A17]/15 px-3 py-1.5 text-xs font-medium text-[#5A5550] transition hover:bg-[#FBF8F3] dark:border-[#3E3E3A] dark:text-[#A1A09A] dark:hover:bg-white/5">Lihat</a>
                                        <button @click="startEdit(work)" class="rounded-full border border-[#1C1A17]/15 px-3 py-1.5 text-xs font-medium text-[#5A5550] transition hover:bg-[#FBF8F3] dark:border-[#3E3E3A] dark:text-[#A1A09A] dark:hover:bg-white/5">Edit</button>
                                        <button @click="removeWork(work)" class="rounded-full border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50 dark:border-red-900/50 dark:text-red-400 dark:hover:bg-red-950/30">Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-else class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3ECE2] text-[#C96B4F] dark:bg-[#2a2520]">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 5v14M5 12h14"/></svg>
                    </div>
                    <h3 class="mt-4 font-['Instrument_Sans'] text-lg font-semibold text-[#1C1A17] dark:text-[#EDEDEC]">Belum ada karya</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Mulai bangun portofoliomu dengan menambahkan karya pertama. Ceritakan proses dan hasil terbaikmu.</p>
                    <button @click="openCreateForm" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#C96B4F] px-5 py-2.5 text-sm font-semibold text-white shadow-[0_6px_16px_rgba(201,107,79,0.2)] transition hover:bg-[#B85C42]">
                        <span class="text-base leading-none">+</span>
                        Tambah karya pertama
                    </button>
                </div>
            </section>
        </div>
    </div>
</template>
