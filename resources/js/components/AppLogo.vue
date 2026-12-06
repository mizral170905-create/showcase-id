<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';

withDefaults(defineProps<{
    showTagline?: boolean;
}>(), {
    showTagline: true,
});
</script>

<template>
    <div class="flex items-center gap-2.5">
        <div class="relative shrink-0">
            <div class="absolute -inset-1 rounded-2xl bg-[#C96B4F]/15 blur-md dark:bg-[#C96B4F]/20"></div>
            <AppLogoIcon class="relative size-9 rounded-[14px] shadow-[0_8px_18px_rgba(201,107,79,0.28)] ring-1 ring-black/5 dark:ring-white/10" />
        </div>
        <div class="grid flex-1 text-left">
            <span class="font-['Instrument_Sans'] text-[15px] font-semibold leading-tight tracking-[-0.01em] text-[#1C1A17] dark:text-[#F5F1EB]">
                Showcase<span class="text-[#C96B4F]">ID</span>
            </span>
            <span v-if="showTagline" class="truncate text-[11px] leading-tight text-[#7A746E] dark:text-[#A1A09A]">Creator workspace</span>
        </div>
    </div>
</template>
