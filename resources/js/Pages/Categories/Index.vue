<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

defineProps({
    categories: Object,
});

const page = usePage();

const hapusKategori = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        router.delete(`/categories/${id}`);
    }
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Data Kategori
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola kategori produk LogistikKu.
                </p>
            </div>

            <Link
                href="/categories/create"
                class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700"
            >
                + Tambah Kategori
            </Link>
        </div>

        <div
            v-if="page.props.flash?.success"
            class="mb-4 rounded-lg bg-green-100 p-4 text-green-700"
        >
            {{ page.props.flash.success }}
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th class="px-5 py-4">Nama Kategori</th>
                            <th class="px-5 py-4">Deskripsi</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="(category, index) in categories.data"
                            :key="category.id"
                            class="hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                {{ categories.from + index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ category.name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ category.description || '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex gap-2">
                                    <Link
                                        :href="`/categories/${category.id}/edit`"
                                        class="rounded-lg bg-yellow-100 px-3 py-2 text-yellow-700 hover:bg-yellow-200"
                                    >
                                        Edit
                                    </Link>

                                    <button
                                        @click="hapusKategori(category.id)"
                                        class="rounded-lg bg-red-100 px-3 py-2 text-red-700 hover:bg-red-200"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="categories.data.length === 0">
                            <td
                                colspan="4"
                                class="px-5 py-10 text-center text-slate-500"
                            >
                                Belum ada data kategori.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
            <span>
                Menampilkan {{ categories.from ?? 0 }} -
                {{ categories.to ?? 0 }} dari {{ categories.total }} data
            </span>

            <div class="flex gap-2">
                <Link
                    v-if="categories.prev_page_url"
                    :href="categories.prev_page_url"
                    class="rounded-lg border px-3 py-2 hover:bg-slate-100"
                >
                    Sebelumnya
                </Link>

                <Link
                    v-if="categories.next_page_url"
                    :href="categories.next_page_url"
                    class="rounded-lg border px-3 py-2 hover:bg-slate-100"
                >
                    Selanjutnya
                </Link>
            </div>
        </div>
    </SidebarLayout>
</template>
