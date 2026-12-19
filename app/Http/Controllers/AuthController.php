<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\StockTransaction;

class AuthController extends Controller
{
    public function create()
    {
        return Inertia::render('Auth/Login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:admin,supplier,customer'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $credentials['role'],
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email, password, atau jenis akun tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();
        $user = $request->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'supplier' => redirect()->route('supplier.dashboard'),
            'customer' => redirect()->route('customer.dashboard'),
            default => abort(403),
        };
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function supplierDashboard(Request $request)
    {
        $supplier = $request->user()->supplier;
        abort_unless($supplier, 403, 'Akun supplier belum terhubung ke data pemasok.');
        $transactions = StockTransaction::with(['product', 'warehouse'])
            ->where('supplier_id', $supplier->id)->latest('transaction_date')->get();
        return Inertia::render('Supplier/Portal', [
            'supplier' => $supplier,
            'transactions' => $transactions,
            'stats' => [
                'transactions' => $transactions->count(),
                'items' => (int) $transactions->sum('quantity'),
                'latest' => optional($transactions->first()?->transaction_date)->format('d M Y') ?? '-',
            ],
            'logisticsWhatsapp' => preg_replace('/\\D+/', '', config('app.logistik_wa_number', env('LOGISTIK_WA_NUMBER', ''))),
        ]);
    }

    public function customerDashboard(Request $request)
    {
        $customer = $request->user()->customer;
        abort_unless($customer, 403, 'Akun customer belum terhubung ke data pelanggan.');
        return Inertia::render('Customer/Dashboard', [
            'customer' => $customer,
            'products' => Product::where('stock', '>', 0)->orderBy('name')->get(),
            'shipments' => Shipment::with('warehouse')->where('customer_id', $customer->id)->latest()->get(),
            'logisticsWhatsapp' => preg_replace('/\\D+/', '', env('LOGISTIK_WA_NUMBER', '')),
        ]);
    }
}
