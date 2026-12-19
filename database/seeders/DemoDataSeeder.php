<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // 1. KATEGORI
            $categoryNames = [
                'Elektronik',
                'Alat Tulis Kantor',
                'Peralatan Gudang',
                'Kemasan',
                'Kebersihan',
                'Perkakas',
                'Suku Cadang',
                'Keselamatan Kerja',
            ];

            $categories = [];

            foreach ($categoryNames as $name) {
                $categories[$name] = Category::firstOrCreate(
                    ['name' => $name]
                );
            }

            // 2. GUDANG
            $warehouseData = [
                ['GDG-001', 'Gudang Jakarta', 'Jakarta'],
                ['GDG-002', 'Gudang Batam', 'Batam'],
                ['GDG-003', 'Gudang Surabaya', 'Surabaya'],
            ];

            foreach ($warehouseData as [$code, $name, $address]) {
                Warehouse::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'address' => $address,
                    ]
                );
            }

            // 3. PEMASOK
            $supplierData = [
                ['SUP-001', 'PT Sumber Elektronik', 'Andi', '081234560001'],
                ['SUP-002', 'CV Mitra ATK', 'Budi', '081234560002'],
                ['SUP-003', 'PT Perkasa Supply', 'Citra', '081234560003'],
                ['SUP-004', 'CV Kemasindo', 'Dedi', '081234560004'],
                ['SUP-005', 'PT Bersih Sejahtera', 'Eka', '081234560005'],
                ['SUP-006', 'Toko Perkakas Jaya', 'Fajar', '081234560006'],
                ['SUP-007', 'PT Komponen Nusantara', 'Gita', '081234560007'],
                ['SUP-008', 'CV Safety Utama', 'Hendra', '081234560008'],
                ['SUP-009', 'PT Digital Niaga', 'Intan', '081234560009'],
                ['SUP-010', 'CV Gudang Mandiri', 'Joko', '081234560010'],
            ];

            foreach ($supplierData as [$code, $name, $contact, $phone]) {
                Supplier::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'contact_person' => $contact,
                        'phone' => $phone,
                    ]
                );
            }

            // 4. PELANGGAN
            $customerData = [
                ['CUS-001', 'PT Maju Bersama', '081234570001'],
                ['CUS-002', 'CV Sinar Abadi', '081234570002'],
                ['CUS-003', 'PT Cipta Karya', '081234570003'],
                ['CUS-004', 'Toko Berkah Jaya', '081234570004'],
                ['CUS-005', 'PT Karya Mandiri', '081234570005'],
                ['CUS-006', 'CV Sukses Makmur', '081234570006'],
                ['CUS-007', 'PT Sentosa Industri', '081234570007'],
                ['CUS-008', 'UD Kencana', '081234570008'],
                ['CUS-009', 'PT Prima Niaga', '081234570009'],
                ['CUS-010', 'CV Mitra Sejati', '081234570010'],
                ['CUS-011', 'PT Bintang Timur', '081234570011'],
                ['CUS-012', 'Toko Sumber Rezeki', '081234570012'],
                ['CUS-013', 'PT Andalan Teknik', '081234570013'],
                ['CUS-014', 'CV Cemerlang', '081234570014'],
                ['CUS-015', 'PT Solusi Industri', '081234570015'],
            ];

            foreach ($customerData as [$code, $name, $phone]) {
                Customer::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'phone' => $phone,
                    ]
                );
            }

            // 5. PRODUK
            $productData = [
                ['PRD-001', 'Laptop Operasional', 'Elektronik', 'unit', 7800000, 8500000, 3],
                ['PRD-002', 'Monitor LED 24 Inci', 'Elektronik', 'unit', 1450000, 1750000, 4],
                ['PRD-003', 'Keyboard USB', 'Elektronik', 'pcs', 85000, 115000, 10],
                ['PRD-004', 'Mouse Wireless', 'Elektronik', 'pcs', 95000, 135000, 10],
                ['PRD-005', 'Printer Laser', 'Elektronik', 'unit', 2100000, 2450000, 2],
                ['PRD-006', 'Kertas A4 80 gsm', 'Alat Tulis Kantor', 'rim', 48000, 56000, 20],
                ['PRD-007', 'Pulpen Gel Hitam', 'Alat Tulis Kantor', 'box', 32000, 42000, 15],
                ['PRD-008', 'Buku Catatan', 'Alat Tulis Kantor', 'pcs', 12000, 18000, 20],
                ['PRD-009', 'Tinta Printer Hitam', 'Alat Tulis Kantor', 'botol', 65000, 85000, 8],
                ['PRD-010', 'Lakban Bening', 'Kemasan', 'roll', 9000, 14000, 30],
                ['PRD-011', 'Kardus Packing M', 'Kemasan', 'pcs', 4500, 7000, 50],
                ['PRD-012', 'Kardus Packing L', 'Kemasan', 'pcs', 6500, 9500, 40],
                ['PRD-013', 'Bubble Wrap', 'Kemasan', 'roll', 38000, 52000, 10],
                ['PRD-014', 'Stretch Film', 'Kemasan', 'roll', 58000, 75000, 8],
                ['PRD-015', 'Hand Pallet 2 Ton', 'Peralatan Gudang', 'unit', 3200000, 3750000, 1],
                ['PRD-016', 'Timbangan Digital', 'Peralatan Gudang', 'unit', 850000, 1050000, 2],
                ['PRD-017', 'Rak Besi 5 Susun', 'Peralatan Gudang', 'unit', 1250000, 1550000, 2],
                ['PRD-018', 'Troli Barang', 'Peralatan Gudang', 'unit', 650000, 825000, 2],
                ['PRD-019', 'Cairan Pembersih Lantai', 'Kebersihan', 'jerigen', 42000, 58000, 10],
                ['PRD-020', 'Sapu Lantai', 'Kebersihan', 'pcs', 18000, 27000, 10],
                ['PRD-021', 'Pel Lantai', 'Kebersihan', 'pcs', 25000, 35000, 8],
                ['PRD-022', 'Kunci Pas Set', 'Perkakas', 'set', 175000, 225000, 3],
                ['PRD-023', 'Obeng Set', 'Perkakas', 'set', 85000, 115000, 5],
                ['PRD-024', 'Tang Kombinasi', 'Perkakas', 'pcs', 42000, 60000, 5],
                ['PRD-025', 'Bearing 6204', 'Suku Cadang', 'pcs', 28000, 42000, 10],
                ['PRD-026', 'V-Belt A-42', 'Suku Cadang', 'pcs', 35000, 52000, 8],
                ['PRD-027', 'Roda Troli 4 Inci', 'Suku Cadang', 'pcs', 55000, 75000, 6],
                ['PRD-028', 'Helm Safety', 'Keselamatan Kerja', 'pcs', 65000, 90000, 10],
                ['PRD-029', 'Sarung Tangan Safety', 'Keselamatan Kerja', 'pasang', 18000, 28000, 15],
                ['PRD-030', 'Rompi Reflektif', 'Keselamatan Kerja', 'pcs', 35000, 50000, 10],
            ];

            foreach ($productData as [
                $code, $name, $category, $unit,
                $purchasePrice, $sellingPrice, $minimumStock
            ]) {
                Product::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'category_id' => $categories[$category]->id,
                        'unit' => $unit,
                        'stock' => 0,
                        'minimum_stock' => $minimumStock,
                        'purchase_price' => $purchasePrice,
                        'selling_price' => $sellingPrice,
                    ]
                );
            }
        });
    }
}
