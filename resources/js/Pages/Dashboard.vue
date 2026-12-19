<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import SidebarLayout from '../Layouts/SidebarLayout.vue';
import StatIcon from '../Components/StatIcon.vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            products: 0,
            categories: 0,
            warehouses: 0,
            suppliers: 0,
            customers: 0,
            incoming: 0,
            outgoing: 0,
            shipments: 0,
            lowStock: 0,
        }),
    },
});

const tanggalHariIni = computed(() =>
    new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date())
);

const cards = [
    { label: 'Total Produk', key: 'products', color: 'bg-blue-50 text-blue-700', accent: 'bg-blue-600', link: '/products' },
    { label: 'Kategori', key: 'categories', color: 'bg-violet-50 text-violet-700', accent: 'bg-violet-600', link: '/categories' },
    { label: 'Gudang', key: 'warehouses', color: 'bg-indigo-50 text-indigo-700', accent: 'bg-indigo-600', link: '/warehouses' },
    { label: 'Pemasok', key: 'suppliers', color: 'bg-orange-50 text-orange-700', accent: 'bg-orange-600', link: '/master/suppliers' },
    { label: 'Pelanggan', key: 'customers', color: 'bg-emerald-50 text-emerald-700', accent: 'bg-emerald-600', link: '/master/customers' },
    { label: 'Pengiriman', key: 'shipments', color: 'bg-cyan-50 text-cyan-700', accent: 'bg-cyan-600', link: '/master/shipments' },
];

const shortcuts = [
    { label: 'Tambah Produk', link: '/products/create', icon: '+' },
    { label: 'Tambah Gudang', link: '/warehouses/create', icon: '+' },
    { label: 'Lihat Kategori', link: '/categories', icon: 'kategori' },
    { label: 'Data Pengiriman', link: '/master/shipments', icon: 'pengiriman' },
];
</script>

<template>
    <SidebarLayout>
        <div class="space-y-7">

            <!-- HEADER DASHBOARD -->
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-indigo-800 p-7 text-white shadow-lg md:p-9">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-indigo-200">{{ tanggalHariIni }}</p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight md:text-4xl">
                        Selamat Datang di LogistikKu
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-indigo-100 md:text-base">
                        Pantau persediaan, kelola gudang, dan awasi aktivitas
                        logistik perusahaan dalam satu sistem terintegrasi.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link href="/products" class="rounded-lg bg-white px-5 py-3 text-sm font-bold text-indigo-900 transition hover:bg-indigo-50">
                            Lihat Data Produk
                        </Link>
                        <Link href="/warehouses" class="rounded-lg border border-white/30 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Kelola Gudang
                        </Link>
                    </div>
                </div>

                <div class="pointer-events-none absolute -right-10 -top-20 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-36 right-40 h-72 w-72 rounded-full bg-indigo-400/10 blur-2xl"></div>
            </section>

            <!-- RINGKASAN SISTEM -->
            <section>
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Ringkasan Sistem</h2>
                        <p class="mt-1 text-sm text-slate-500">Kondisi data terkini LogistikKu.</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                        Sistem Aktif
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <Link v-for="card in cards" :key="card.key" :href="card.link"
                        class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ card.label }}</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                    {{ stats[card.key] ?? 0 }}
                                </p>
                                <p class="mt-2 text-xs text-slate-400">Lihat informasi</p>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl" :class="card.color">
                                <StatIcon :name="card.label" />
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 h-1 w-full scale-x-0 transition duration-300 group-hover:scale-x-100" :class="card.accent"></div>
                    </Link>
                </div>
            </section>

            <!-- AKTIVITAS STOK -->
            <section>
                <h2 class="mb-4 text-xl font-bold text-slate-800">Aktivitas Persediaan</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-xl border border-emerald-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total Barang Masuk</p>
                                <p class="mt-3 text-3xl font-bold text-emerald-700">{{ stats.incoming ?? 0 }}</p>
                                <p class="mt-2 text-xs text-slate-400">Jumlah transaksi stok masuk</p>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-50 text-2xl font-bold text-emerald-700">+</div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-rose-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total Barang Keluar</p>
                                <p class="mt-3 text-3xl font-bold text-rose-700">{{ stats.outgoing ?? 0 }}</p>
                                <p class="mt-2 text-xs text-slate-400">Jumlah transaksi stok keluar</p>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-rose-50 text-2xl font-bold text-rose-700">-</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PERINGATAN STOK -->
            <section class="rounded-xl border p-6 shadow-sm"
                :class="stats.lowStock > 0 ? 'border-amber-200 bg-amber-50' : 'border-emerald-200 bg-emerald-50'">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl text-xl font-bold"
                            :class="stats.lowStock > 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'">
                            !
                        </div>
                        <div>
                            <h3 class="font-bold" :class="stats.lowStock > 0 ? 'text-amber-900' : 'text-emerald-900'">
                                {{ stats.lowStock > 0 ? 'Peringatan Stok Menipis' : 'Kondisi Stok Aman' }}
                            </h3>
                            <p class="mt-1 text-sm" :class="stats.lowStock > 0 ? 'text-amber-800' : 'text-emerald-800'">
                                {{ stats.lowStock > 0
                                    ? `${stats.lowStock} produk memiliki stok pada atau di bawah batas minimum.`
                                    : 'Tidak ada produk yang mencapai batas minimum stok.' }}
                            </p>
                        </div>
                    </div>
                    <Link href="/products" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">
                        Periksa Produk
                    </Link>
                </div>
            </section>

            <!-- AKSES CEPAT -->
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-800">Akses Cepat</h2>
                    <p class="mt-1 text-sm text-slate-500">Akses halaman yang sering digunakan.</p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <Link v-for="item in shortcuts" :key="item.label" :href="item.link"
                        class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-lg font-bold text-indigo-700">
                            <template v-if="item.icon === '+'">+</template>
                            <StatIcon v-else :name="item.icon" class="h-6 w-6" />
                        </span>
                        <span class="text-sm font-semibold text-slate-700">{{ item.label }}</span>
                    </Link>
                </div>
            </section>

            <!-- FOOTER -->
            <div class="pb-3 text-center text-xs text-slate-400">
                LogistikKu - Sistem Informasi Manajemen Logistik
            </div>

        </div>
    </SidebarLayout>
</template>