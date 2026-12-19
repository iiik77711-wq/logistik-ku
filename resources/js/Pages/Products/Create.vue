<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

defineProps({
    categories: Array,
});

const form = useForm({
    category_id: '',
    code: '',
    name: '',
    unit: 'pcs',
    stock: 0,
    minimum_stock: 5,
    purchase_price: 0,
    selling_price: 0,
    description: '',
});

const simpanProduk = () => {
    form.post('/products');
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Tambah Produk</h1>
            <p class="mt-1 text-sm text-slate-500">
                Masukkan informasi produk baru.
            </p>
        </div>

        <div class="max-w-3xl rounded-xl border bg-white p-6 shadow-sm">
            <form @submit.prevent="simpanProduk" class="space-y-5">

                <div>
                    <label class="mb-2 block text-sm font-semibold">Kategori</label>
                    <select v-model="form.category_id"
                        class="w-full rounded-lg border p-3">
                        <option value="">Pilih Kategori</option>
                        <option v-for="category in categories"
                            :key="category.id" :value="category.id">
                            {{ category.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.category_id" class="text-sm text-red-600">
                        {{ form.errors.category_id }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Kode Produk</label>
                    <input v-model="form.code" type="text"
                        placeholder="Contoh: BRG001"
                        class="w-full rounded-lg border p-3">
                    <p v-if="form.errors.code" class="text-sm text-red-600">
                        {{ form.errors.code }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Nama Produk</label>
                    <input v-model="form.name" type="text"
                        placeholder="Nama produk"
                        class="w-full rounded-lg border p-3">
                    <p v-if="form.errors.name" class="text-sm text-red-600">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Satuan</label>
                        <input v-model="form.unit" type="text"
                            placeholder="pcs, kg, liter"
                            class="w-full rounded-lg border p-3">
                        <p v-if="form.errors.unit" class="text-sm text-red-600">
                            {{ form.errors.unit }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Stok</label>
                        <input v-model.number="form.stock" type="number" min="0"
                            class="w-full rounded-lg border p-3">
                        <p v-if="form.errors.stock" class="text-sm text-red-600">
                            {{ form.errors.stock }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Stok Minimum</label>
                        <input v-model.number="form.minimum_stock" type="number" min="0"
                            class="w-full rounded-lg border p-3">
                        <p v-if="form.errors.minimum_stock" class="text-sm text-red-600">
                            {{ form.errors.minimum_stock }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Harga Beli</label>
                        <input v-model.number="form.purchase_price" type="number" min="0"
                            class="w-full rounded-lg border p-3">
                        <p v-if="form.errors.purchase_price" class="text-sm text-red-600">
                            {{ form.errors.purchase_price }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Harga Jual</label>
                        <input v-model.number="form.selling_price" type="number" min="0"
                            class="w-full rounded-lg border p-3">
                        <p v-if="form.errors.selling_price" class="text-sm text-red-600">
                            {{ form.errors.selling_price }}
                        </p>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Deskripsi</label>
                    <textarea v-model="form.description" rows="4"
                        placeholder="Keterangan produk..."
                        class="w-full rounded-lg border p-3"></textarea>
                </div>

                <div class="flex flex-wrap gap-3 pt-3">
                    <button type="submit" :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Produk' }}
                    </button>

                    <Link href="/products"
                        class="rounded-lg border px-5 py-3 font-semibold text-slate-600">
                        Kembali
                    </Link>
                </div>
            </form>
        </div>
    </SidebarLayout>
</template>
