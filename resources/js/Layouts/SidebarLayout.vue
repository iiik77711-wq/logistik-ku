<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const role = computed(() => page.props.auth?.user?.role);

const menus = computed(() => {
    if (role.value === 'admin') {
        return [
            { title: 'Dashboard Admin', url: '/admin/dashboard' },
            {
                title: 'Data Master',
                items: [
                    { title: 'Kategori', url: '/categories' },
                    { title: 'Produk', url: '/products' },
                    { title: 'Gudang', url: '/warehouses' },
                    { title: 'Pemasok', url: '/suppliers' },
                    { title: 'Pelanggan', url: '/customers' },
                ]
            },
            {
                title: 'Operasional',
                items: [
                    { title: 'Transaksi Stok', url: '/master/transactions' },
                    { title: 'Pengiriman', url: '/master/shipments' },
                    { title: 'Pergerakan Stok', url: '/master/movements' },
                ]
            },
        ];
    }

    if (role.value === 'supplier') {
        return [
            { title: 'Dashboard Supplier', url: '/supplier/dashboard' },
            {
                title: 'Informasi Supplier',
                items: [
                    { title: 'Profil Supplier', url: '/supplier/dashboard#profil' },
                    { title: 'Riwayat Pemasokan', url: '/supplier/dashboard#riwayat' },
                ]
            },
        ];
    }

    return [];
});

const isActive = (url) => {
    const path = url.split('#')[0];
    return page.url.split('#')[0] === path;
};
</script>

<template>
    <div class="min-h-screen bg-slate-100 md:flex">
        <aside class="w-full bg-slate-900 text-white md:min-h-screen md:w-64">
            <div class="border-b border-slate-700 p-6">
                <h1 class="text-2xl font-bold">LogistikKu</h1>
                <p class="mt-1 text-sm text-slate-400">
                    Sistem Informasi Logistik
                </p>
                <p class="mt-3 inline-block rounded-lg bg-indigo-600 px-3 py-1 text-xs font-bold uppercase">
                    {{ role }}
                </p>
            </div>

            <nav class="space-y-6 p-4">
                <div v-for="menu in menus" :key="menu.title">
                    <p
                        v-if="menu.items"
                        class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400"
                    >
                        {{ menu.title }}
                    </p>

                    <Link
                        v-if="menu.url"
                        :href="menu.url"
                        class="mb-1 flex items-center rounded-lg px-3 py-3 text-sm"
                        :class="isActive(menu.url)
                            ? 'bg-indigo-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800'"
                    >
                        {{ menu.title }}
                    </Link>

                    <Link
                        v-for="item in menu.items || []"
                        :key="item.url"
                        :href="item.url"
                        class="mb-1 flex items-center rounded-lg px-3 py-3 text-sm"
                        :class="isActive(item.url)
                            ? 'bg-indigo-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800'"
                    >
                        {{ item.title }}
                    </Link>
                </div>
            </nav>
        </aside>

        <main class="min-w-0 flex-1">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">
                        Sistem Informasi Logistik
                    </h2>
                    <p class="text-xs text-slate-500">
                        {{ role === 'admin' ? 'Panel Administrator' : 'Portal Supplier' }}
                    </p>
                </div>

                <div class="flex items-center gap-3 text-sm">
                    <span class="text-slate-600">
                        {{ page.props.auth?.user?.name }}
                    </span>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="rounded-lg bg-slate-900 px-3 py-2 text-white hover:bg-slate-700"
                    >
                        Keluar
                    </Link>
                </div>
            </header>

            <div class="p-6">
                <slot />
            </div>
        </main>
    </div>
</template>
