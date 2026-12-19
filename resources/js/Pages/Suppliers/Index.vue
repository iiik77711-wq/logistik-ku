<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';
const props = defineProps({ suppliers: Object });
const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);
const remove = (id) => { if (confirm('Yakin ingin menghapus data pemasok ini?')) router.delete('/suppliers/' + id); };
</script>
<template>
    <SidebarLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div><h1 class="text-2xl font-bold text-slate-800">Data Pemasok</h1><p class="mt-1 text-sm text-slate-500">Kelola data pemasok.</p></div>
            <Link href="/suppliers/create" class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white">+ Tambah Pemasok</Link>
        </div>
        <div v-if="flashSuccess" class="mb-5 rounded-lg bg-green-50 p-4 text-green-700">{{ flashSuccess }}</div>
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm"><thead class="bg-slate-50 text-slate-600"><tr><th class="p-4">No</th><th class="p-4">Kode Pemasok</th><th class="p-4">Nama Pemasok</th><th class="p-4">Nama Kontak</th><th class="p-4">Nomor Telepon</th><th class="p-4">Email</th><th class="p-4">Alamat</th><th class="p-4">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100"><tr v-for="(item,index) in suppliers.data" :key="item.id"><td class="p-4">{{ suppliers.from + index }}</td><td class="p-4">{{ item.code || "-" }}</td><td class="p-4">{{ item.name || "-" }}</td><td class="p-4">{{ item.contact_person || "-" }}</td><td class="p-4">{{ item.phone || "-" }}</td><td class="p-4">{{ item.email || "-" }}</td><td class="p-4">{{ item.address || "-" }}</td><td class="p-4"><div class="flex gap-2"><Link :href="`/suppliers/${item.id}/edit`" class="rounded bg-amber-100 px-3 py-2 text-amber-700">Edit</Link><button @click="remove(item.id)" class="rounded bg-red-100 px-3 py-2 text-red-700">Hapus</button></div></td></tr>
            <tr v-if="!suppliers.data.length"><td colspan="8" class="p-8 text-center text-slate-500">Belum ada data.</td></tr></tbody></table>
        </div>
        <div class="mt-5 flex flex-wrap gap-2"><Link v-for="link in suppliers.links" :key="link.label" :href="link.url || '#'" :class="['rounded border px-3 py-2 text-sm',link.active ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600',!link.url ? 'pointer-events-none opacity-50' : '']" v-html="link.label" /></div>
    </SidebarLayout>
</template>
