<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::where('code', 'SUP-001')->first();
        $customer = Customer::where('code', 'CUS-001')->first();

        if ($supplier) {
            $supplier->update(['email' => 'supplier@logistikku.test']);
        }
        if ($customer) {
            $customer->update(['email' => 'customer@logistikku.test']);
        }

        User::updateOrCreate(['email' => 'admin@logistikku.test'], [
            'name' => 'Administrator LogistikKu',
            'password' => 'Admin123!',
            'role' => 'admin',
            'supplier_id' => null,
            'customer_id' => null,
        ]);

        if ($supplier) {
            User::updateOrCreate(['email' => 'supplier@logistikku.test'], [
                'name' => $supplier->name,
                'password' => 'Supplier123!',
                'role' => 'supplier',
                'supplier_id' => $supplier->id,
                'customer_id' => null,
            ]);
        }

        if ($customer) {
            User::updateOrCreate(['email' => 'customer@logistikku.test'], [
                'name' => $customer->name,
                'password' => 'Customer123!',
                'role' => 'customer',
                'supplier_id' => null,
                'customer_id' => $customer->id,
            ]);
        }
    }
}
