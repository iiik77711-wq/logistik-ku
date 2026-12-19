<script setup>
import { reactive } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({ email: '', password: '', role: 'admin', remember: false });
const roles = [
    { value: 'admin', label: 'Admin', detail: 'Kelola seluruh operasional' },
    { value: 'supplier', label: 'Supplier', detail: 'Pantau riwayat pasokan' },
    { value: 'customer', label: 'Customer', detail: 'Lihat produk dan pengiriman' },
];
</script>

<template>
    <Head title="Login - LogistikKu" />
    <div class="min-h-screen bg-slate-950 px-4 py-10 flex items-center justify-center">
        <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-2xl font-black text-white">L</div>
                <h1 class="text-3xl font-bold text-slate-900">LogistikKu</h1>
                <p class="mt-2 text-sm text-slate-500">Masuk ke Sistem Informasi Logistik</p>
            </div>
            <form @submit.prevent="form.post('/login')" class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Jenis akun</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button v-for="role in roles" :key="role.value" type="button" @click="form.role = role.value"
                            class="rounded-xl border p-3 text-sm font-semibold transition"
                            :class="form.role === role.value ? 'border-indigo-600 bg-indigo-50 text-indigo-700 ring-2 ring-indigo-100' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            {{ role.label }}
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">{{ roles.find(r => r.value === form.role)?.detail }}</p>
                    <p v-if="form.errors.role" class="mt-1 text-sm text-red-600">{{ form.errors.role }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input v-model="form.email" type="email" required autocomplete="username" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="nama@email.com">
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                    <input v-model="form.password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="Masukkan password">
                    <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600"><input v-model="form.remember" type="checkbox" class="rounded border-slate-300 text-indigo-600"> Ingat saya</label>
                <button :disabled="form.processing" class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-bold text-white hover:bg-indigo-700 disabled:opacity-60">{{ form.processing ? 'Memproses...' : 'Masuk' }}</button>
                <p v-if="form.hasErrors && !form.errors.email" class="text-center text-sm text-red-600">Periksa kembali data login.</p>
            </form>
            <p class="mt-6 text-center text-xs text-slate-400">Akses demo hanya untuk penggunaan lokal.</p>
        </div>
    </div>
</template>
