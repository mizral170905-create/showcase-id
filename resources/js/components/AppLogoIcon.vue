<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 64 64"
        fill="none"
        :class="className"
        v-bind="$attrs"
        aria-hidden="true"
    >
        <defs>
            <linearGradient id="showcaseid-mark-bg" x1="10" y1="8" x2="54" y2="56" gradientUnits="userSpaceOnUse">
                <stop stop-color="#D97A5E" />
                <stop offset="1" stop-color="#B85C42" />
            </linearGradient>
            <linearGradient id="showcaseid-mark-shine" x1="18" y1="16" x2="46" y2="46" gradientUnits="userSpaceOnUse">
                <stop stop-color="#FFFFFF" stop-opacity="0.28" />
                <stop offset="1" stop-color="#FFFFFF" stop-opacity="0" />
            </linearGradient>
        </defs>
        <rect x="6" y="6" width="52" height="52" rx="18" fill="url(#showcaseid-mark-bg)" />
        <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="17.25" stroke="#FFFFFF" stroke-opacity="0.18" stroke-width="1.5" />
        <path d="M18 18.5C18 15.4624 20.4624 13 23.5 13H40.5C43.5376 13 46 15.4624 46 18.5V18.5C46 21.5376 43.5376 24 40.5 24H26.5C24.567 24 23 25.567 23 27.5V27.5C23 29.433 24.567 31 26.5 31H39.5C43.6421 31 47 34.3579 47 38.5V38.5C47 42.6421 43.6421 46 39.5 46H22.5C19.4624 46 17 43.5376 17 40.5V40.5" stroke="#FFF8F4" stroke-width="4.5" stroke-linecap="round"/>
        <path d="M39.5 18.5H44.5" stroke="#FFE7DD" stroke-width="3" stroke-linecap="round" stroke-opacity="0.9"/>
        <circle cx="44.5" cy="38.5" r="2.5" fill="#FFE7DD" fill-opacity="0.95" />
        <path d="M10 24C10 16.268 16.268 10 24 10H40C47.732 10 54 16.268 54 24V28" stroke="url(#showcaseid-mark-shine)" stroke-width="2.5" stroke-linecap="round"/>
    </svg>
</template>
