<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { home, register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const showPasswordLogin = ref(false);
</script>

<template>
    <Head title="Masuk — ShowcaseID">
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    </Head>

    <div class="min-h-screen bg-[#F7F4EF] text-[#1C1A17] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-24 left-[-6rem] h-72 w-72 rounded-full bg-[#F0D9B5]/70 blur-3xl dark:bg-[#C96B4F]/10" />
            <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-[#D7E7E1]/70 blur-3xl dark:bg-[#3E7A5A]/10" />
        </div>

        <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-5 py-6 sm:px-8">
            <header class="flex items-center justify-between">
                <Link :href="home()" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1C1A17] text-sm font-bold text-[#F7F4EF] dark:bg-[#EDEDEC] dark:text-[#1C1A17]">S</div>
                    <div>
                        <p class="font-['Instrument_Sans'] text-lg font-semibold tracking-tight">ShowcaseID</p>
                        <p class="-mt-1 text-[11px] tracking-wide text-[#6B6560] dark:text-[#A1A09A]">ruang karya kreator</p>
                    </div>
                </Link>
                <Link :href="home()" class="rounded-full px-4 py-2 text-sm text-[#5A5550] transition hover:bg-[#1C1A17]/5 hover:text-[#1C1A17] dark:text-[#A1A09A] dark:hover:bg-white/5 dark:hover:text-[#EDEDEC]">
                    ? Kembali ke beranda
                </Link>
            </header>

            <div class="grid flex-1 items-center gap-10 py-10 lg:grid-cols-[1.05fr_.95fr] lg:py-14">
                <section class="max-w-xl">
                    <p class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#1C1A17]/15 bg-white/60 px-3 py-1 text-xs font-medium tracking-wide text-[#5A5550] dark:border-white/10 dark:bg-white/5 dark:text-[#A1A09A]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#C96B4F]" />
                        Selamat datang kembali
                    </p>
                    <h1 class="font-['Instrument_Sans'] text-4xl leading-[1.08] font-semibold tracking-tight text-balance sm:text-5xl">
                        Lanjutkan perjalanan
                        <span class="text-[#C96B4F]">karyamu.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-[#5A5550] dark:text-[#A1A09A]">
                        Masuk untuk mengelola portofolio, mengunggah karya baru, dan berinteraksi dengan kreator lain di ShowcaseID.
                    </p>

                    <div class="mt-10 space-y-4">
                        <div class="flex items-start gap-4 rounded-2xl border border-[#1C1A17]/10 bg-white/55 p-4 backdrop-blur dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBEAE6] text-[#C96B4F] dark:bg-[#C96B4F]/15">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Pamerkan karya terbaik</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Upload karya, atur kategori, dan bangun portofolio publik yang rapi.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-[#1C1A17]/10 bg-white/55 p-4 backdrop-blur dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF3EE] text-[#3E7A5A] dark:bg-[#3E7A5A]/15 dark:text-[#7FC5A0]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Dapatkan apresiasi</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Kumpulkan like dan komentar yang membangun dari komunitas.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-[#1C1A17]/10 bg-white/55 p-4 backdrop-blur dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F3ECE2] text-[#8A5A3A] dark:bg-[#8A5A3A]/15 dark:text-[#E0B08A]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Bangun identitas kreator</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Punya halaman profil yang bisa dibagikan ke klien atau recruiter.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 rounded-2xl border border-[#C96B4F]/15 bg-[#FBEAE6]/50 px-4 py-3 text-sm text-[#7A4B3A] dark:border-[#C96B4F]/20 dark:bg-[#C96B4F]/10 dark:text-[#F2CFC3]">
                        <span class="font-medium">Coba demo:</span> <span class="font-mono text-[13px]">demo@showcase.id</span> / <span class="font-mono text-[13px]">password</span>
                    </div>
                </section>

                <section class="w-full lg:justify-self-end">
                    <div class="mx-auto w-full max-w-md rounded-3xl border border-[#1C1A17]/10 bg-white/80 p-7 shadow-[0_12px_40px_rgba(28,26,23,0.08)] backdrop-blur sm:p-8 dark:border-white/10 dark:bg-[#161615]/90">
                        <div class="mb-6">
                            <h2 class="font-['Instrument_Sans'] text-2xl font-semibold tracking-tight">Masuk ke akun</h2>
                            <p class="mt-2 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Pilih cara masuk yang paling nyaman untukmu.</p>
                        </div>

                        <div
                            v-if="status"
                            class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm font-medium text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-300"
                        >
                            {{ status }}
                        </div>

                        <div class="space-y-4">
                            <PasskeyVerify />

                            <div class="relative py-1">
                                <div class="absolute inset-0 flex items-center">
                                    <span class="w-full border-t border-[#1C1A17]/10 dark:border-white/10" />
                                </div>
                                <div class="relative flex justify-center text-xs uppercase">
                                    <span class="bg-white/80 px-3 text-[#8A847E] dark:bg-[#161615] dark:text-[#A1A09A]">atau pakai email</span>
                                </div>
                            </div>

                            <button
                                v-if="!showPasswordLogin"
                                type="button"
                                @click="showPasswordLogin = true"
                                class="inline-flex w-full items-center justify-center rounded-xl border border-[#1C1A17]/15 bg-[#FCFAF7] px-4 py-3 text-sm font-medium text-[#3A3632] transition hover:bg-white dark:border-white/10 dark:bg-white/[0.03] dark:text-[#EDEDEC] dark:hover:bg-white/[0.06]"
                            >
                                Lanjut dengan email & password
                            </button>

                            <Form
                                v-if="showPasswordLogin"
                                v-bind="store.form()"
                                :reset-on-success="['password']"
                                v-slot="{ errors, processing }"
                                class="flex flex-col gap-5"
                            >
                                <div class="grid gap-2">
                                    <Label for="email">Email</Label>
                                    <Input
                                        id="email"
                                        type="email"
                                        name="email"
                                        required
                                        v-focus
                                        :tabindex="1"
                                        autocomplete="email"
                                        placeholder="nama@email.com"
                                        class="h-11 rounded-xl border-[#1C1A17]/15 bg-[#FCFAF7] dark:border-white/10 dark:bg-[#111110]"
                                    />
                                    <InputError :message="errors.email" />
                                </div>

                                <div class="grid gap-2">
                                    <div class="flex items-center justify-between">
                                        <Label for="password">Password</Label>
                                        <TextLink
                                            v-if="canResetPassword"
                                            :href="request()"
                                            class="text-sm text-[#C96B4F]"
                                            :tabindex="5"
                                        >
                                            Lupa password?
                                        </TextLink>
                                    </div>
                                    <PasswordInput
                                        id="password"
                                        name="password"
                                        required
                                        :tabindex="2"
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                        class="h-11 rounded-xl border-[#1C1A17]/15 bg-[#FCFAF7] dark:border-white/10 dark:bg-[#111110]"
                                    />
                                    <InputError :message="errors.password" />
                                </div>

                                <div class="flex items-center justify-between">
                                    <Label for="remember" class="flex items-center space-x-3 text-sm font-normal text-[#5A5550] dark:text-[#A1A09A]">
                                        <Checkbox id="remember" name="remember" :tabindex="3" />
                                        <span>Ingat saya</span>
                                    </Label>
                                    <button type="button" @click="showPasswordLogin = false" class="text-sm text-[#8A847E] hover:text-[#1C1A17] dark:hover:text-[#EDEDEC]">Sembunyikan</button>
                                </div>

                                <Button
                                    type="submit"
                                    class="mt-1 h-11 w-full rounded-full bg-[#1C1A17] text-white hover:bg-[#3A3632] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white"
                                    :tabindex="4"
                                    :disabled="processing"
                                    data-test="login-button"
                                >
                                    <Spinner v-if="processing" />
                                    Masuk
                                </Button>
                            </Form>
                        </div>

                        <p class="mt-8 text-center text-sm text-[#6B6560] dark:text-[#A1A09A]">
                            Belum punya akun?
                            <TextLink :href="register()" :tabindex="6" class="font-medium text-[#C96B4F]">Daftar gratis</TextLink>
                        </p>
                    </div>

                    <p class="mx-auto mt-5 max-w-md text-center text-xs leading-relaxed text-[#8A847E] dark:text-[#6f6f6c]">
                        Dengan masuk, kamu bisa mengelola karya, memberi like, dan menulis komentar di ShowcaseID.
                    </p>
                </section>
            </div>
        </div>
    </div>
</template>
