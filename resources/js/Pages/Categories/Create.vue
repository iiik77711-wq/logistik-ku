<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

const form = useForm({
    name: '',
    description: '',
});

const simpanKategori = () => {
    form.post('/categories');
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">
                Tambah Kategori
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Masukkan informasi kategori produk baru.
            </p>
        </div>

        <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form @submit.prevent="simpanKategori" class="space-y-5">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Kategori
                    </label>

                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Contoh: Elektronik"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    />

                    <p
                        v-if="form.errors.name"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi
                    </label>

                    <textarea
                        v-model="form.description"
                        rows="4"
                        placeholder="Masukkan deskripsi kategori..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    ></textarea>

                    <p
                        v-if="form.errors.description"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 pt-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{
                            form.processing
                                ? 'Menyimpan...'
                                : 'Simpan Kategori'
                        }}
                    </button>

                    <Link
                        href="/categories"
                        class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100"
                    >
                        Kembali
                    </Link>
                </div>

            </form>
        </div>
    </SidebarLayout>
</template>
