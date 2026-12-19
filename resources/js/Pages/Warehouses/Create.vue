<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

const form = useForm({
    code: '',
    name: '',
    address: '',
    phone: '',
});

const simpanGudang = () => {
    form.post('/warehouses');
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">
                Tambah Gudang
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Masukkan informasi gudang baru.
            </p>
        </div>

        <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form @submit.prevent="simpanGudang" class="space-y-5">

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Kode Gudang *
                    </label>
                    <input
                        v-model="form.code"
                        type="text"
                        placeholder="Contoh: GDG001"
                        class="w-full rounded-lg border border-slate-300 p-3"
                    />
                    <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">
                        {{ form.errors.code }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Nama Gudang *
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Masukkan nama gudang"
                        class="w-full rounded-lg border border-slate-300 p-3"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Alamat Gudang
                    </label>
                    <textarea
                        v-model="form.address"
                        rows="3"
                        placeholder="Masukkan alamat gudang"
                        class="w-full rounded-lg border border-slate-300 p-3"
                    ></textarea>
                    <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">
                        {{ form.errors.address }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Nomor Telepon
                    </label>
                    <input
                        v-model="form.phone"
                        type="text"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-lg border border-slate-300 p-3"
                    />
                    <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">
                        {{ form.errors.phone }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 pt-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Gudang' }}
                    </button>

                    <Link
                        href="/warehouses"
                        class="rounded-lg border border-slate-300 px-5 py-3 font-semibold text-slate-600"
                    >
                        Kembali
                    </Link>
                </div>
            </form>
        </div>
    </SidebarLayout>
</template>
