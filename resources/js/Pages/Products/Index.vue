<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

const props = defineProps({
    products: Object,
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(angka ?? 0);
};

const hapusProduk = (id) => {
    if (confirm('Yakin ingin menghapus produk ini?')) {
        router.delete(`/products/${id}`);
    }
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Data Produk</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola seluruh data produk LogistikKu.
                </p>
            </div>

            <Link href="/products/create"
                class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white">
                + Tambah Produk
            </Link>
        </div>

        <div v-if="flashSuccess" class="mb-5 rounded-lg bg-green-50 p-4 text-green-700">{{ flashSuccess }}</div>
        <div v-if="page.props.errors?.delete" class="mb-5 rounded-lg bg-red-50 p-4 text-red-700">{{ page.props.errors.delete }}</div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Harga Jual</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    <tr v-for="(product, index) in products.data"
                        :key="product.id">
                        <td class="p-4">{{ products.from + index }}</td>
                        <td class="p-4">{{ product.code }}</td>
                        <td class="p-4">{{ product.name }}</td>
                        <td class="p-4">{{ product.category?.name ?? '-' }}</td>
                        <td class="p-4">
                            {{ product.stock }} {{ product.unit }}
                        </td>
                        <td class="p-4">
                            {{ formatRupiah(product.selling_price) }}
                        </td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <Link :href="`/products/${product.id}/edit`"
                                    class="rounded bg-amber-100 px-3 py-2 text-amber-700">
                                    Edit
                                </Link>

                                <button @click="hapusProduk(product.id)"
                                    class="rounded bg-red-100 px-3 py-2 text-red-700">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="!products.data.length">
                        <td colspan="7" class="p-8 text-center text-slate-500">
                            Belum ada data produk.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </SidebarLayout>
</template>
