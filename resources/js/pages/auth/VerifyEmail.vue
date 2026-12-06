<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { logout } from '@/routes';

defineOptions({
    layout: {
        title: '',
        description:
            'Kami sudah mengirim link verifikasi ke alamat email kamu. Buka email tersebut dan klik link verifikasi untuk melanjutkan.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Verifikasi Email" />

    <div class="space-y-6 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3ECE2] text-[#C96B4F] dark:bg-[#2a2520]">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 7.5v9a2.25 2.25 0 0 1-2.25 2.25h-15A2.25 2.25 0 0 1 2.25 16.5v-9m19.5 0A2.25 2.25 0 0 0 19.5 5.25h-15A2.25 2.25 0 0 0 2.25 7.5m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 9.66A2.25 2.25 0 0 1 2.25 7.743V7.5" />
            </svg>
        </div>

        <div
            v-if="status === 'verification-link-sent'"
            class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300"
        >
            Link verifikasi baru sudah dikirim ke email kamu.
        </div>

        <div class="rounded-2xl border border-[#1C1A17]/10 bg-[#FBF8F3] px-5 py-4 text-left text-sm leading-relaxed text-[#5A5550] dark:border-[#3E3E3A] dark:bg-[#1a1a19] dark:text-[#A1A09A]">
            <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Langkah selanjutnya</p>
            <ol class="mt-2 list-decimal space-y-1 pl-5">
                <li>Cek inbox (dan folder spam/promosi) email kamu.</li>
                <li>Klik tombol/link verifikasi dari ShowcaseID.</li>
                <li>Kembali ke sini dan lanjutkan eksplorasi karya.</li>
            </ol>
        </div>

        <div class="flex flex-col gap-3">
            <Link href="/" class="inline-flex w-full items-center justify-center rounded-full bg-[#1C1A17] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#3A3632] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white">
                Kembali ke beranda
            </Link>
            <TextLink :href="logout()" as="button" class="mx-auto block text-sm">
                Log out
            </TextLink>
        </div>
    </div>
</template>
