<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

const props = defineProps({
    stats: Object,
    transactions: Array,
    shipmentsList: Array,
    suppliers: Array,
    logisticsWhatsapp: String,
});
const cards = computed(() => [
    { label: 'Total Produk', value: props.stats?.products ?? 0, icon: '▦', tone: 'blue' },
    { label: 'Supplier Aktif', value: props.stats?.suppliers ?? 0, icon: '♙', tone: 'violet' },
    { label: 'Stok Masuk', value: props.stats?.incoming ?? 0, icon: '↓', tone: 'green' },
    { label: 'Stok Keluar', value: props.stats?.outgoing ?? 0, icon: '↑', tone: 'orange' },
    { label: 'Pengiriman', value: props.stats?.shipments ?? 0, icon: '▣', tone: 'cyan' },
    { label: 'Stok Menipis', value: props.stats?.lowStock ?? 0, icon: '!', tone: 'red' },
]);
const money = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);
const date = value => value ? new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(value)) : '-';
const waLink = (phone, supplier) => {
    const number = String(phone || '').replace(/\D/g, '').replace(/^0/, '62');
    const message = `Halo ${supplier}, saya dari bagian LogistikKu. Saya ingin berkoordinasi mengenai pasokan barang.`;
    return number ? `https://wa.me/${number}?text=${encodeURIComponent(message)}` : null;
};
const printReport = () => window.print();
</script>

<template>
    <SidebarLayout>
        <div class="space-y-7 admin-report">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-blue-800 p-7 text-white shadow-xl md:p-9">
                <div class="relative z-10 max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[.22em] text-blue-200">Pusat kendali operasional</p>
                    <h1 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">Dashboard Admin</h1>
                    <p class="mt-3 text-sm leading-6 text-blue-100">Kelola persediaan, pantau pemasok, dan awasi pengiriman LogistikKu dari satu tempat.</p>
                    <div class="mt-6 flex flex-wrap gap-3 no-print">
                        <button @click="printReport" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-slate-900 shadow hover:bg-blue-50">Cetak / Simpan PDF</button>
                        <Link href="/products" class="rounded-xl border border-white/30 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10">Kelola Produk</Link>
                    </div>
                </div>
                <div class="absolute -right-12 -top-20 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
                <div class="absolute -bottom-28 right-40 h-64 w-64 rounded-full bg-cyan-300/10 blur-3xl"></div>
            </section>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <article v-for="card in cards" :key="card.label" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div><p class="text-sm font-medium text-slate-500">{{ card.label }}</p><p class="mt-2 text-3xl font-black text-slate-900">{{ card.value }}</p></div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-2xl font-bold text-indigo-700">{{ card.icon }}</span>
                    </div>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div><h2 class="font-bold text-slate-900">Transaksi stok terbaru</h2><p class="mt-1 text-xs text-slate-500">Aktivitas barang masuk dan keluar</p></div><Link href="/master/transactions" class="text-sm font-semibold text-indigo-600 no-print">Lihat semua →</Link></div>
                    <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Produk</th><th class="px-5 py-3">Supplier</th><th class="px-5 py-3">Jenis</th><th class="px-5 py-3">Jumlah</th></tr></thead><tbody class="divide-y divide-slate-100"><tr v-for="item in transactions" :key="item.id"><td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">{{ item.transaction_code }}</td><td class="px-5 py-4">{{ item.product?.name || '-' }}</td><td class="px-5 py-4">{{ item.supplier?.name || '-' }}</td><td class="px-5 py-4"><span :class="item.type === 'masuk' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700'" class="rounded-full px-2.5 py-1 text-xs font-bold">{{ item.type }}</span></td><td class="px-5 py-4 font-semibold">{{ item.quantity }}</td></tr><tr v-if="!transactions?.length"><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada transaksi stok.</td></tr></tbody></table></div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4"><h2 class="font-bold text-slate-900">Hubungi supplier</h2><p class="mt-1 text-xs text-slate-500">Koordinasi cepat melalui WhatsApp</p></div>
                    <div class="space-y-3"><div v-for="supplier in suppliers" :key="supplier.id" class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3"><div class="min-w-0"><p class="truncate text-sm font-bold text-slate-800">{{ supplier.name }}</p><p class="text-xs text-slate-500">{{ supplier.phone || 'Nomor belum tersedia' }}</p><Link :href="`/admin/suppliers/${supplier.id}/portal`" class="mt-1 inline-block text-xs font-semibold text-indigo-600 no-print">Buka portal supplier</Link></div><a v-if="waLink(supplier.phone, supplier.name)" :href="waLink(supplier.phone, supplier.name)" target="_blank" rel="noopener" class="shrink-0 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700 no-print">WhatsApp</a><span v-else class="text-xs text-slate-400">No. kosong</span></div><p v-if="!suppliers?.length" class="py-8 text-center text-sm text-slate-400">Belum ada data supplier.</p></div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold text-slate-900">Monitoring pengiriman</h2><p class="mt-1 text-xs text-slate-500">Ringkasan pengiriman terakhir</p></div>
                <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Kode Pengiriman</th><th class="px-5 py-3">Pelanggan</th><th class="px-5 py-3">Gudang</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Status</th></tr></thead><tbody class="divide-y divide-slate-100"><tr v-for="shipment in shipmentsList" :key="shipment.id"><td class="px-5 py-4 font-semibold">{{ shipment.shipment_code }}</td><td class="px-5 py-4">{{ shipment.customer?.name || '-' }}</td><td class="px-5 py-4">{{ shipment.warehouse?.name || '-' }}</td><td class="px-5 py-4">{{ date(shipment.shipment_date) }}</td><td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold capitalize text-blue-700">{{ shipment.status }}</span></td></tr><tr v-if="!shipmentsList?.length"><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada data pengiriman.</td></tr></tbody></table></div>
            </section>
            <p class="text-center text-xs text-slate-400">Laporan dibuat dari data LogistikKu · {{ new Date().toLocaleDateString('id-ID') }}</p>
        </div>
    </SidebarLayout>
</template>

<style>
@media print {
    @page { size: A4 landscape; margin: 12mm; }
    body { background: white !important; }
    aside, header, .no-print { display: none !important; }
    main, main > div { padding: 0 !important; margin: 0 !important; }
    .admin-report { gap: 14px !important; }
    .admin-report section { break-inside: avoid; box-shadow: none !important; }
    .admin-report table { font-size: 10px !important; }
}
</style>
