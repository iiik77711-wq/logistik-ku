<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
});

const icons = {
    produk: 'M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z M4 7.5l8 4.5 8-4.5 M12 12v9 M8 5.3l8 4.5',
    kategori: 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
    gudang: 'M3 21V9l9-5 9 5v12 M2 21h20 M7 21v-9h10v9 M7 15h10 M7 18h10',
    pemasok: 'M3 21V10l6 4v-4l6 4V4h4l2 17H3z M7 18h1 M12 18h1 M17 18h1',
    pelanggan: 'M5 8a4 4 0 108 0 4 4 0 10-8 0 M2 21a7 7 0 0114 0 M16 4.2a4 4 0 010 7.6 M18 14.5a7 7 0 014 6.5',
    pengiriman: 'M8 17h6V5H2v12h2 M14 9h4l4 4v4h-2 M4 18a2 2 0 104 0 2 2 0 10-4 0 M16 18a2 2 0 104 0 2 2 0 10-4 0',
};

const path = computed(() => icons[props.name.toLowerCase().replace('total ', '')]);
</script>

<template>
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path :d="path" />
    </svg>
</template>