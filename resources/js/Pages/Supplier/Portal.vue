<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import SidebarLayout from '../../Layouts/SidebarLayout.vue';

const props = defineProps({
    supplier: {
        type: Object,
        default: () => ({})
    },
    transactions: {
        type: Array,
        default: () => []
    },
    stats: {
        type: Object,
        default: () => ({
            transactions: 0,
            items: 0,
            latest: '-'
        })
    },
    logisticsWhatsapp: {
        type: String,
        default: ''
    }
});

const page = usePage();

const returnUrl = computed(() =>
    page.props.auth?.user?.role === 'admin'
        ? '/admin/dashboard'
        : '/supplier/dashboard'
);

const formattedDate = (value) => {
    if (!value) return '-';

    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    }).format(new Date(value));
};

const message = computed(() =>
    `Halo tim LogistikKu, saya ${props.supplier?.name || ''} (${props.supplier?.code || ''}). Saya ingin menanyakan informasi terkait pasokan dan transaksi barang. Mohon bantuannya.\n\nTerima kasih.`
);

const whatsappUrl = computed(() =>
    props.logisticsWhatsapp
        ? `https://wa.me/${props.logisticsWhatsapp}?text=${encodeURIComponent(message.value)}`
        : null
);

const printReport = () => {
    window.print();
};
</script>

<template>
    <Head title="Dashboard Supplier" />

    <SidebarLayout>
        <div class="supplier-report space-y-6">

            <!-- DASHBOARD UTAMA -->
            <section
                id="dashboard"
                class="overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-950 via-teal-900 to-cyan-800 p-7 text-white shadow-xl md:p-9"
            >
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.22em] text-emerald-200">
                            Portal Mitra LogistikKu
                        </p>

                        <h1 class="mt-3 text-3xl font-black md:text-4xl">
                            Selamat datang,
                            {{ supplier.name }}
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-100">
                            Pantau catatan pemasokan, riwayat transaksi,
                            profil perusahaan, dan komunikasi dengan tim logistik.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs text-emerald-100">
                            Kode Supplier
                        </p>

                        <p class="mt-1 text-xl font-black">
                            {{ supplier.code || '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3 no-print">
                    <button
                        @click="printReport"
                        class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-950 hover:bg-emerald-50"
                    >
                        Cetak / Simpan PDF
                    </button>

                    <a
                        v-if="whatsappUrl"
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener"
                        class="rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-400"
                    >
                        Chat LogistikKu via WhatsApp
                    </a>

                    <span
                        v-else
                        class="rounded-xl border border-white/30 px-4 py-3 text-xs text-emerald-100"
                    >
                        WhatsApp logistik belum dikonfigurasi Admin.
                    </span>
                </div>
            </section>

            <!-- NAVIGASI CEPAT -->
            <section class="grid gap-3 sm:grid-cols-3 no-print">
                <a
                    href="#dashboard"
                    class="rounded-xl border border-slate-200 bg-white p-4 font-semibold text-slate-700 shadow-sm hover:border-emerald-500 hover:text-emerald-700"
                >
                    <span class="block text-lg">⌂</span>
                    Dashboard Supplier
                </a>

                <a
                    href="#profil"
                    class="rounded-xl border border-slate-200 bg-white p-4 font-semibold text-slate-700 shadow-sm hover:border-emerald-500 hover:text-emerald-700"
                >
                    <span class="block text-lg">♙</span>
                    Profil Supplier
                </a>

                <a
                    href="#riwayat"
                    class="rounded-xl border border-slate-200 bg-white p-4 font-semibold text-slate-700 shadow-sm hover:border-emerald-500 hover:text-emerald-700"
                >
                    <span class="block text-lg">▤</span>
                    Riwayat Pemasokan
                </a>
            </section>

            <!-- STATISTIK -->
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">
                        Total Transaksi
                    </p>

                    <p class="mt-2 text-3xl font-black text-slate-900">
                        {{ stats.transactions ?? 0 }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Riwayat pemasokan tercatat
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">
                        Total Barang Dipasok
                    </p>

                    <p class="mt-2 text-3xl font-black text-slate-900">
                        {{ stats.items ?? 0 }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Akumulasi kuantitas barang masuk
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">
                        Transaksi Terakhir
                    </p>

                    <p class="mt-2 text-xl font-black text-slate-900">
                        {{ stats.latest || '-' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Tanggal transaksi terbaru
                    </p>
                </article>
            </section>

            <!-- PROFIL DAN RIWAYAT -->
            <section class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">

                <!-- PROFIL SUPPLIER -->
                <div
                    id="profil"
                    class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                >
                    <div class="mb-5">
                        <h2 class="font-bold text-slate-900">
                            Profil Supplier
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Informasi kontak yang terdaftar
                        </p>
                    </div>

                    <dl class="space-y-4 text-sm">

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Nama Perusahaan
                            </dt>

                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ supplier.name || '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Kode Supplier
                            </dt>

                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ supplier.code || '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Nama Kontak
                            </dt>

                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ supplier.contact_person || '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Nomor Telepon
                            </dt>

                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ supplier.phone || '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Email
                            </dt>

                            <dd class="mt-1 break-all font-semibold text-slate-800">
                                {{ supplier.email || '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Alamat
                            </dt>

                            <dd class="mt-1 leading-6 text-slate-700">
                                {{ supplier.address || '-' }}
                            </dd>
                        </div>
                    </dl>

                    <a
                        v-if="whatsappUrl"
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener"
                        class="mt-6 flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-700 no-print"
                    >
                        Hubungi Bagian Logistik
                    </a>
                </div>

                <!-- RIWAYAT PEMASOKAN -->
                <div
                    id="riwayat"
                    class="scroll-mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                >
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h2 class="font-bold text-slate-900">
                            Riwayat Pemasokan
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Daftar transaksi yang tercatat atas Supplier ini
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">

                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Kode Transaksi</th>
                                    <th class="px-5 py-3">Produk</th>
                                    <th class="px-5 py-3">Gudang</th>
                                    <th class="px-5 py-3">Tanggal</th>
                                    <th class="px-5 py-3">Jumlah</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                <tr
                                    v-for="item in transactions"
                                    :key="item.id"
                                >
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">
                                        {{ item.transaction_code || '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ item.product?.name || '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ item.warehouse?.name || '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        {{ formattedDate(item.transaction_date) }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 font-bold">
                                        {{ item.quantity }}
                                        {{ item.product?.unit || '' }}
                                    </td>
                                </tr>

                                <tr v-if="!transactions?.length">
                                    <td
                                        colspan="5"
                                        class="px-5 py-12 text-center text-slate-400"
                                    >
                                        Belum ada riwayat pemasokan untuk Supplier ini.
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- FOOTER -->
            <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                <span>LogistikKu · Portal Supplier</span>

                <Link
                    :href="returnUrl"
                    class="font-semibold text-indigo-600 hover:text-indigo-800 no-print"
                >
                    Kembali ke Dashboard
                </Link>
            </div>

        </div>
    </SidebarLayout>
</template>

<style>
html {
    scroll-behavior: smooth;
}

@media print {
    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    body {
        background: white !important;
    }

    aside,
    header,
    .no-print {
        display: none !important;
    }

    main,
    main > div {
        padding: 0 !important;
        margin: 0 !important;
    }

    .supplier-report {
        gap: 14px !important;
    }

    .supplier-report section,
    .supplier-report article {
        break-inside: avoid;
        box-shadow: none !important;
    }

    .supplier-report table {
        font-size: 10px !important;
    }
}
</style>
