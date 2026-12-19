<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';
const props = defineProps({ supplier: Object });

const form = useForm({
    code: props.supplier?.code ?? '',
    name: props.supplier?.name ?? '',
    contact_person: props.supplier?.contact_person ?? '',
    phone: props.supplier?.phone ?? '',
    email: props.supplier?.email ?? '',
    address: props.supplier?.address ?? ''
});
const submit = () => { form.put('/suppliers/' + props.supplier.id); };
</script>

<template>
    <SidebarLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Edit Pemasok</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi informasi pemasok.</p>
        </div>
        <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Kode Pemasok *</label>
                    <input v-model="form.code" type="text" rows="3" class="w-full rounded-lg border border-slate-300 p-3" />
                    <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</p>
                </div><div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Pemasok *</label>
                    <input v-model="form.name" type="text" rows="3" class="w-full rounded-lg border border-slate-300 p-3" />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div><div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Kontak</label>
                    <input v-model="form.contact_person" type="text" rows="3" class="w-full rounded-lg border border-slate-300 p-3" />
                    <p v-if="form.errors.contact_person" class="mt-1 text-sm text-red-600">{{ form.errors.contact_person }}</p>
                </div><div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nomor Telepon</label>
                    <input v-model="form.phone" type="text" rows="3" class="w-full rounded-lg border border-slate-300 p-3" />
                    <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
                </div><div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input v-model="form.email" type="email" rows="3" class="w-full rounded-lg border border-slate-300 p-3" />
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                </div><div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Alamat</label>
                    <textarea v-model="form.address"  rows="3" class="w-full rounded-lg border border-slate-300 p-3" />
                    <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="form.processing" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white disabled:opacity-50">{{ form.processing ? 'Menyimpan...' : 'Simpan' }}</button>
                    <Link href="/suppliers" class="rounded-lg border px-5 py-3 font-semibold text-slate-600">Kembali</Link>
                </div>
            </form>
        </div>
    </SidebarLayout>
</template>
