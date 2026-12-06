<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { home, login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();
</script>

<template>
    <Head title="Daftar — ShowcaseID">
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    </Head>

    <div class="min-h-screen bg-[#F7F4EF] text-[#1C1A17] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-24 right-[-6rem] h-72 w-72 rounded-full bg-[#F0D9B5]/70 blur-3xl dark:bg-[#C96B4F]/10" />
            <div class="absolute bottom-0 left-0 h-96 w-96 rounded-full bg-[#D7E7E1]/70 blur-3xl dark:bg-[#3E7A5A]/10" />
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
                        Mulai perjalanan kreatifmu
                    </p>
                    <h1 class="font-['Instrument_Sans'] text-4xl leading-[1.08] font-semibold tracking-tight text-balance sm:text-5xl">
                        Bangun portofolio yang
                        <span class="text-[#C96B4F]">bikin dilirik.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-[#5A5550] dark:text-[#A1A09A]">
                        Daftar gratis untuk memamerkan karya, dapat apresiasi lewat like & komentar, dan punya halaman portofolio yang bisa dibagikan.
                    </p>

                    <div class="mt-10 space-y-4">
                        <div class="flex items-start gap-4 rounded-2xl border border-[#1C1A17]/10 bg-white/55 p-4 backdrop-blur dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBEAE6] text-[#C96B4F] dark:bg-[#C96B4F]/15">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Satu tempat untuk semua karya</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">UI/UX, branding, ilustrasi, web app — tampilkan semuanya dalam portofolio rapi.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-[#1C1A17]/10 bg-white/55 p-4 backdrop-blur dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF3EE] text-[#3E7A5A] dark:bg-[#3E7A5A]/15 dark:text-[#7FC5A0]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Upload cepat, tampil elegan</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Tambah cover dari URL atau upload file, lalu publikasi dalam hitungan detik.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 rounded-2xl border border-[#1C1A17]/10 bg-white/55 p-4 backdrop-blur dark:border-white/10 dark:bg-white/[0.03]">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F3ECE2] text-[#8A5A3A] dark:bg-[#8A5A3A]/15 dark:text-[#E0B08A]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-[#1C1A17] dark:text-[#EDEDEC]">Feedback yang membangun</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Dapat like dan komentar dari sesama kreator untuk berkembang lebih cepat.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="w-full lg:justify-self-end">
                    <div class="mx-auto w-full max-w-md rounded-3xl border border-[#1C1A17]/10 bg-white/80 p-7 shadow-[0_12px_40px_rgba(28,26,23,0.08)] backdrop-blur sm:p-8 dark:border-white/10 dark:bg-[#161615]/90">
                        <div class="mb-6">
                            <h2 class="font-['Instrument_Sans'] text-2xl font-semibold tracking-tight">Buat akun</h2>
                            <p class="mt-2 text-sm leading-relaxed text-[#6B6560] dark:text-[#A1A09A]">Gratis. Mulai pamerkan karya pertamamu hari ini.</p>
                        </div>

                        <Form
                            v-bind="store.form()"
                            :reset-on-success="['password', 'password_confirmation']"
                            v-slot="{ errors, processing }"
                            class="flex flex-col gap-5"
                        >
                            <div class="grid gap-2">
                                <Label for="name">Nama lengkap</Label>
                                <Input
                                    id="name"
                                    type="text"
                                    required
                                    v-focus
                                    :tabindex="1"
                                    autocomplete="name"
                                    name="name"
                                    placeholder="Nama kamu"
                                    class="h-11 rounded-xl border-[#1C1A17]/15 bg-[#FCFAF7] dark:border-white/10 dark:bg-[#111110]"
                                />
                                <InputError :message="errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="email">Email</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    :tabindex="2"
                                    autocomplete="email"
                                    name="email"
                                    placeholder="nama@email.com"
                                    class="h-11 rounded-xl border-[#1C1A17]/15 bg-[#FCFAF7] dark:border-white/10 dark:bg-[#111110]"
                                />
                                <InputError :message="errors.email" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password">Password</Label>
                                <PasswordInput
                                    id="password"
                                    required
                                    :tabindex="3"
                                    autocomplete="new-password"
                                    name="password"
                                    placeholder="Buat password"
                                    :passwordrules="passwordRules"
                                    class="h-11 rounded-xl border-[#1C1A17]/15 bg-[#FCFAF7] dark:border-white/10 dark:bg-[#111110]"
                                />
                                <InputError :message="errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation">Konfirmasi password</Label>
                                <PasswordInput
                                    id="password_confirmation"
                                    required
                                    :tabindex="4"
                                    autocomplete="new-password"
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    :passwordrules="passwordRules"
                                    class="h-11 rounded-xl border-[#1C1A17]/15 bg-[#FCFAF7] dark:border-white/10 dark:bg-[#111110]"
                                />
                                <InputError :message="errors.password_confirmation" />
                            </div>

                            <Button
                                type="submit"
                                class="mt-2 h-11 w-full rounded-full bg-[#1C1A17] text-white hover:bg-[#3A3632] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white"
                                tabindex="5"
                                :disabled="processing"
                                data-test="register-user-button"
                            >
                                <Spinner v-if="processing" />
                                Buat akun
                            </Button>
                        </Form>

                        <p class="mt-8 text-center text-sm text-[#6B6560] dark:text-[#A1A09A]">
                            Sudah punya akun?
                            <TextLink :href="login()" :tabindex="6" class="font-medium text-[#C96B4F]">Masuk</TextLink>
                        </p>
                    </div>

                    <p class="mx-auto mt-5 max-w-md text-center text-xs leading-relaxed text-[#8A847E] dark:text-[#6f6f6c]">
                        Dengan mendaftar, kamu bisa langsung mengelola portofolio dan mempublikasikan karya di ShowcaseID.
                    </p>
                </section>
            </div>
        </div>
    </div>
</template>
