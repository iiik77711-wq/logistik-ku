<script setup>
import { computed } from 'vue';
import SidebarLayout from '../Layouts/SidebarLayout.vue';

const props = defineProps({
    type: String,
    data: Object,
});

const titles = {
    categories: 'Data Kategori',
    warehouses: 'Data Gudang',
    suppliers: 'Data Pemasok',
    customers: 'Data Pelanggan',
    products: 'Data Produk',
    transactions: 'Transaksi Stok',
    shipments: 'Data Pengiriman',
    movements: 'Pergerakan Stok',
};

const title = computed(() => titles[props.type] || 'Data Master');

const columns = computed(() => {
    const fields = {
        categories: ['id', 'name', 'description'],
        warehouses: ['code', 'name', 'address', 'phone'],
        suppliers: ['code', 'name', 'contact_person', 'phone', 'email'],
        customers: ['code', 'name', 'phone', 'email'],
        products: ['code', 'name', 'unit', 'stock', 'minimum_stock', 'purchase_price', 'selling_price'],
        transactions: ['transaction_code', 'type', 'product_id', 'warehouse_id', 'quantity', 'transaction_date'],
        shipments: ['shipment_code', 'customer_id', 'warehouse_id', 'shipment_date', 'status'],
        movements: ['product_id', 'warehouse_id', 'quantity_change', 'stock_before', 'stock_after'],
    };

    return fields[props.type] || [];
});

const formatLabel = (field) => {
    return field.replaceAll('_', ' ').replace(/\b\w/g, letter => letter.toUpperCase());
};
</script>

<template>
    <SidebarLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ title }}</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola informasi {{ title.toLowerCase() }}</p>
            </div>

            <div class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                Total Data: {{ data.total }}
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th v-for="column in columns" :key="column" class="px-5 py-4">
                                {{ formatLabel(column) }}
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="(item, index) in data.data" :key="item.id" class="hover:bg-slate-50">
                            <td class="px-5 py-4">{{ data.from + index }}</td>
                            <td v-for="column in columns" :key="column" class="px-5 py-4 text-slate-700">
                                {{ item[column] ?? '-' }}
                            </td>
                        </tr>

                        <tr v-if="data.data.length === 0">
                            <td :colspan="columns.length + 1" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data tersedia.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
            <span>Menampilkan {{ data.from ?? 0 }} - {{ data.to ?? 0 }} dari {{ data.total }} data</span>
            <div class="flex gap-2">
                <a v-if="data.prev_page_url" :href="data.prev_page_url"
                    class="rounded-lg border px-3 py-2 hover:bg-slate-100">Sebelumnya</a>
                <a v-if="data.next_page_url" :href="data.next_page_url"
                    class="rounded-lg border px-3 py-2 hover:bg-slate-100">Selanjutnya</a>
            </div>
        </div>
    </SidebarLayout>
</template>
