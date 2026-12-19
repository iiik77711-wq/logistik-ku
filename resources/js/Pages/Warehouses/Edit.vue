<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';
const props = defineProps({ warehouse: Object });
const form = useForm({ code: props.warehouse.code, name: props.warehouse.name, address: props.warehouse.address ?? '', phone: props.warehouse.phone ?? '' });
const update = () => form.put(`/warehouses/${props.warehouse.id}`);
</script>
<template>
<SidebarLayout><div class="mb-6"><h1 class="text-2xl font-bold text-slate-800">Edit Gudang</h1><p class="mt-1 text-sm text-slate-500">Perbarui informasi gudang.</p></div>
<div class="max-w-3xl rounded-xl border bg-white p-6 shadow-sm"><form @submit.prevent="update" class="space-y-5">
<div><label class="mb-2 block text-sm font-semibold">Kode Gudang *</label><input v-model="form.code" class="w-full rounded-lg border p-3"/><p v-if="form.errors.code" class="text-sm text-red-600">{{ form.errors.code }}</p></div>
<div><label class="mb-2 block text-sm font-semibold">Nama Gudang *</label><input v-model="form.name" class="w-full rounded-lg border p-3"/><p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p></div>
<div><label class="mb-2 block text-sm font-semibold">Alamat</label><textarea v-model="form.address" rows="3" class="w-full rounded-lg border p-3"/><p v-if="form.errors.address" class="text-sm text-red-600">{{ form.errors.address }}</p></div>
<div><label class="mb-2 block text-sm font-semibold">Nomor Telepon</label><input v-model="form.phone" class="w-full rounded-lg border p-3"/><p v-if="form.errors.phone" class="text-sm text-red-600">{{ form.errors.phone }}</p></div>
<div class="flex gap-3"><button :disabled="form.processing" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white">{{ form.processing ? 'Menyimpan...' : 'Update Gudang' }}</button><Link href="/warehouses" class="rounded-lg border px-5 py-3 font-semibold">Kembali</Link></div>
</form></div></SidebarLayout>
</template>
