<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\StockTransaction;
use App\Models\StockMovement;
use App\Models\Shipment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OperationalSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();
        $customers = Customer::all();

        if (
            $products->isEmpty() ||
            $warehouses->isEmpty() ||
            $suppliers->isEmpty() ||
            $customers->isEmpty()
        ) {
            $this->command->warn(
                'Data master belum lengkap. Isi produk, gudang, supplier, dan pelanggan terlebih dahulu.'
            );
            return;
        }

        DB::transaction(function () use (
            $products,
            $warehouses,
            $suppliers,
            $customers
        ) {
            $userId = DB::table('users')->value('id');

            // Buat transaksi barang masuk dan keluar.
            for ($i = 1; $i <= 20; $i++) {
                $product = $products[($i - 1) % $products->count()];
                $warehouse = $warehouses[($i - 1) % $warehouses->count()];
                $isIncoming = $i <= 10;

                $code = 'DEMO-TRX-' . str_pad($i, 4, '0', STR_PAD_LEFT);

                if (StockTransaction::where('transaction_code', $code)->exists()) {
                    continue;
                }

                $quantity = rand(5, 25);
                $before = $product->stock;

                $transaction = StockTransaction::create([
                    'transaction_code' => $code,
                    'type' => $isIncoming ? 'masuk' : 'keluar',
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'supplier_id' => $isIncoming
                        ? $suppliers[($i - 1) % $suppliers->count()]->id
                        : null,
                    'customer_id' => !$isIncoming
                        ? $customers[($i - 1) % $customers->count()]->id
                        : null,
                    'user_id' => $userId,
                    'quantity' => $quantity,
                    'transaction_date' => now()->subDays($i)->toDateString(),
                    'notes' => 'Transaksi demonstrasi LogistikKu',
                ]);

                $change = $isIncoming ? $quantity : -$quantity;
                $after = max(0, $before + $change);

                StockMovement::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'stock_transaction_id' => $transaction->id,
                    'quantity_change' => $change,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'description' => $isIncoming
                        ? 'Barang masuk'
                        : 'Barang keluar',
                ]);

                $product->update(['stock' => $after]);
            }

            // Buat data pengiriman.
            for ($i = 1; $i <= 10; $i++) {
                $code = 'DEMO-SHP-' . str_pad($i, 4, '0', STR_PAD_LEFT);

                Shipment::firstOrCreate(
                    ['shipment_code' => $code],
                    [
                        'customer_id' => $customers[($i - 1) % $customers->count()]->id,
                        'warehouse_id' => $warehouses[($i - 1) % $warehouses->count()]->id,
                        'user_id' => $userId,
                        'shipment_date' => now()->subDays($i)->toDateString(),
                        'status' => ['diproses', 'dikirim', 'selesai'][($i - 1) % 3],
                        'destination' => $customers[($i - 1) % $customers->count()]->address,
                        'notes' => 'Pengiriman demonstrasi LogistikKu',
                    ]
                );
            }
        });

        $this->command->info('Data operasional demonstrasi berhasil dibuat.');
    }
}
