<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';

const props = defineProps({ customer: Object, products: Array, shipments: Array, logisticsWhatsapp: String });
const page = usePage();
const waLink = props.logisticsWhatsapp ? `https://wa.me/${props.logisticsWhatsapp}?text=${encodeURIComponent('Halo Admin LogistikKu, saya ingin bertanya mengenai pesanan.')}` : null;
const money = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);
</script>

<template>
    <Head title="Dashboard Customer" />
    <div class="min-h-screen bg-slate-100">
        <header class="flex flex-wrap items-center justify-between gap-3 bg-slate-900 px-6 py-4 text-white">
            <div><h1 class="text-xl font-bold">LogistikKu</h1><p class="text-xs text-slate-300">Portal Customer</p></div>
            <div class="flex items-center gap-4 text-sm"><span>{{ page.props.auth.user.name }}</span><Link href="/logout" method="post" as="button" class="rounded-lg bg-white/10 px-3 py-2 hover:bg-white/20">Keluar</Link></div>
        </header>
        <main class="mx-auto max-w-7xl space-y-6 p-6">
            <section class="rounded-2xl bg-white p-6 shadow-sm"><p class="text-sm text-slate-500">Selamat datang</p><h2 class="mt-1 text-2xl font-bold text-slate-900">{{ customer.name }}</h2><p class="mt-2 text-sm text-slate-500">{{ customer.code }} · {{ customer.phone || 'Nomor telepon belum diisi' }}</p></section>
            <section class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Produk tersedia</p><p class="mt-2 text-3xl font-bold">{{ products.length }}</p></div>
                <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Pengiriman saya</p><p class="mt-2 text-3xl font-bold">{{ shipments.length }}</p></div>
                <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Bantuan Admin</p><a v-if="waLink" :href="waLink" target="_blank" rel="noopener" class="mt-3 inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white">Chat WhatsApp</a><p v-else class="mt-2 text-sm text-slate-400">Nomor WhatsApp belum diatur.</p></div>
            </section>
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-bold">Katalog Produk</h3>
                <div v-if="products.length" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="product in products" :key="product.id" class="rounded-xl border border-slate-200 p-4"><h4 class="font-semibold">{{ product.name }}</h4><p class="mt-1 text-sm text-slate-500">{{ product.code }} · Stok {{ product.stock }} {{ product.unit }}</p><p class="mt-3 font-bold text-indigo-700">{{ money(product.selling_price) }}</p></article>
                </div>
                <p v-else class="text-sm text-slate-500">Belum ada produk tersedia.</p>
                <p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">Pemesanan online akan diaktifkan pada tahap berikutnya. Untuk sementara, hubungi Admin melalui WhatsApp.</p>
            </section>
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-bold">Status Pengiriman</h3>
                <div v-if="shipments.length" class="overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr class="border-b text-slate-500"><th class="pb-3">Kode</th><th class="pb-3">Tanggal</th><th class="pb-3">Status</th><th class="pb-3">Tujuan</th></tr></thead><tbody><tr v-for="shipment in shipments" :key="shipment.id" class="border-b last:border-0"><td class="py-3 font-semibold">{{ shipment.shipment_code }}</td><td class="py-3">{{ shipment.shipment_date }}</td><td class="py-3"><span class="rounded-full bg-indigo-50 px-3 py-1 text-indigo-700">{{ shipment.status }}</span></td><td class="py-3">{{ shipment.destination || '-' }}</td></tr></tbody></table></div>
                <p v-else class="text-sm text-slate-500">Belum ada pengiriman untuk akun ini.</p>
            </section>
        </main>
    </div>
</template>
