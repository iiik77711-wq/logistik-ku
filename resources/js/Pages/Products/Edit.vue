<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';
const props = defineProps({ product: Object, categories: Array });
const form = useForm({
    category_id: props.product.category_id ?? '', code: props.product.code, name: props.product.name,
    unit: props.product.unit, stock: props.product.stock, minimum_stock: props.product.minimum_stock,
    purchase_price: props.product.purchase_price, selling_price: props.product.selling_price,
    description: props.product.description ?? '',
});
const update = () => form.put(`/products/${props.product.id}`);
</script>
<template>
<SidebarLayout>
 <div class="mb-6"><h1 class="text-2xl font-bold text-slate-800">Edit Produk</h1><p class="mt-1 text-sm text-slate-500">Perbarui informasi produk.</p></div>
 <div class="max-w-3xl rounded-xl border bg-white p-6 shadow-sm"><form @submit.prevent="update" class="grid gap-5 md:grid-cols-2">
  <div><label class="mb-2 block text-sm font-semibold">Kategori</label><select v-model="form.category_id" class="w-full rounded-lg border p-3"><option value="">Tanpa kategori</option><option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option></select><p v-if="form.errors.category_id" class="text-sm text-red-600">{{ form.errors.category_id }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Kode Produk *</label><input v-model="form.code" class="w-full rounded-lg border p-3"/><p v-if="form.errors.code" class="text-sm text-red-600">{{ form.errors.code }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Nama Produk *</label><input v-model="form.name" class="w-full rounded-lg border p-3"/><p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Satuan *</label><input v-model="form.unit" class="w-full rounded-lg border p-3"/><p v-if="form.errors.unit" class="text-sm text-red-600">{{ form.errors.unit }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Stok Awal *</label><input :value="form.stock" type="number" min="0" readonly class="w-full rounded-lg border bg-slate-100 p-3 text-slate-500"/><p class="mt-1 text-xs text-slate-500">Stok diubah melalui transaksi stok, bukan dari data master.</p><p v-if="form.errors.stock" class="text-sm text-red-600">{{ form.errors.stock }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Minimum Stok *</label><input v-model="form.minimum_stock" type="number" min="0" class="w-full rounded-lg border p-3"/><p v-if="form.errors.minimum_stock" class="text-sm text-red-600">{{ form.errors.minimum_stock }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Harga Beli *</label><input v-model="form.purchase_price" type="number" min="0" step="0.01" class="w-full rounded-lg border p-3"/><p v-if="form.errors.purchase_price" class="text-sm text-red-600">{{ form.errors.purchase_price }}</p></div>
  <div><label class="mb-2 block text-sm font-semibold">Harga Jual *</label><input v-model="form.selling_price" type="number" min="0" step="0.01" class="w-full rounded-lg border p-3"/><p v-if="form.errors.selling_price" class="text-sm text-red-600">{{ form.errors.selling_price }}</p></div>
  <div class="md:col-span-2"><label class="mb-2 block text-sm font-semibold">Deskripsi</label><textarea v-model="form.description" rows="3" class="w-full rounded-lg border p-3"/><p v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</p></div>
  <div class="flex gap-3 md:col-span-2"><button :disabled="form.processing" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white">{{ form.processing ? 'Menyimpan...' : 'Update Produk' }}</button><Link href="/products" class="rounded-lg border px-5 py-3 font-semibold">Kembali</Link></div>
 </form></div>
</SidebarLayout>
</template>
