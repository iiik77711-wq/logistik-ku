<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Shipment;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LogisticsController extends Controller
{
    public function dashboard()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'warehouses' => Warehouse::count(),
                'suppliers' => Supplier::count(),
                'customers' => Customer::count(),
                'incoming' => StockTransaction::where('type', 'masuk')->count(),
                'outgoing' => StockTransaction::where('type', 'keluar')->count(),
                'shipments' => Shipment::count(),
                'lowStock' => Product::whereColumn('stock', '<=', 'minimum_stock')->count(),
            ],
        ]);
    }


    public function adminDashboard()
    {
        $transactions = StockTransaction::with(['product', 'supplier', 'warehouse'])->latest('transaction_date')->take(12)->get();
        $shipments = Shipment::with(['customer', 'warehouse'])->latest('shipment_date')->take(8)->get();
        $suppliers = Supplier::latest()->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'products' => Product::count(),
                'suppliers' => Supplier::count(),
                'warehouses' => Warehouse::count(),
                'incoming' => StockTransaction::where('type', 'masuk')->sum('quantity'),
                'outgoing' => StockTransaction::where('type', 'keluar')->sum('quantity'),
                'shipments' => Shipment::count(),
                'lowStock' => Product::whereColumn('stock', '<=', 'minimum_stock')->count(),
            ],
            'transactions' => $transactions,
            'shipmentsList' => $shipments,
            'suppliers' => $suppliers,
            'logisticsWhatsapp' => preg_replace('/\D+/', '', env('LOGISTIK_WA_NUMBER', '')),
        ]);
    }

    public function supplierPortal(Supplier $supplier)
    {
        $transactions = StockTransaction::with(['product', 'warehouse'])
            ->where('supplier_id', $supplier->id)->latest('transaction_date')->get();
        $totalItems = (int) $transactions->sum('quantity');

        return Inertia::render('Supplier/Portal', [
            'supplier' => $supplier,
            'transactions' => $transactions,
            'stats' => [
                'transactions' => $transactions->count(),
                'items' => $totalItems,
                'latest' => optional($transactions->first()?->transaction_date)->format('d M Y') ?? '-',
            ],
            'logisticsWhatsapp' => preg_replace('/\D+/', '', env('LOGISTIK_WA_NUMBER', '')),
        ]);
    }

    public function index(string $type)
    {
        $models = [
            'categories' => Category::class,
            'warehouses' => Warehouse::class,
            'suppliers' => Supplier::class,
            'customers' => Customer::class,
            'products' => Product::class,
            'transactions' => StockTransaction::class,
            'shipments' => Shipment::class,
            'movements' => StockMovement::class,
        ];

        abort_unless(isset($models[$type]), 404);

        $data = $models[$type]::latest()->paginate(10)->withQueryString();

        return Inertia::render('Master', [
            'type' => $type,
            'data' => $data,
        ]);
    }
}
