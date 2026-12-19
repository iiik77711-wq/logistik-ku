<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

defineProps({
    warehouses: Object,
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const hapusGudang = (id) => {
    if (confirm('Yakin ingin menghapus gudang ini?')) {
        router.delete(`/warehouses/${id}`);
    }
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Data Gudang</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola informasi gudang penyimpanan.
                </p>
            </div>

            <Link href="/warehouses/create"
                class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                + Tambah Gudang
            </Link>
        </div>

        <div v-if="flashSuccess" class="mb-5 rounded-lg bg-green-50 p-4 text-green-700">{{ flashSuccess }}</div>
        <div v-if="page.props.errors?.delete" class="mb-5 rounded-lg bg-red-50 p-4 text-red-700">{{ page.props.errors.delete }}</div>

        <div class="overflow-x-auto rounded-xl border bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Kode Gudang</th>
                        <th class="p-4">Nama Gudang</th>
                        <th class="p-4">Alamat</th>
                        <th class="p-4">Telepon</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    <tr v-for="(warehouse, index) in warehouses.data"
                        :key="warehouse.id">
                        <td class="p-4">{{ warehouses.from + index }}</td>
                        <td class="p-4">{{ warehouse.code }}</td>
                        <td class="p-4 font-medium">{{ warehouse.name }}</td>
                        <td class="p-4">{{ warehouse.address || '-' }}</td>
                        <td class="p-4">{{ warehouse.phone || '-' }}</td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <Link :href="`/warehouses/${warehouse.id}/edit`"
                                    class="rounded bg-amber-100 px-3 py-2 text-amber-700">
                                    Edit
                                </Link>

                                <button @click="hapusGudang(warehouse.id)"
                                    class="rounded bg-red-100 px-3 py-2 text-red-700">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="!warehouses.data.length">
                        <td colspan="6" class="p-8 text-center text-slate-500">
                            Belum ada data gudang.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <Link v-for="link in warehouses.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                    'rounded border px-3 py-2 text-sm',
                    link.active ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600',
                    !link.url ? 'pointer-events-none opacity-50' : ''
                ]"
                v-html="link.label" />
        </div>
    </SidebarLayout>
</template>
