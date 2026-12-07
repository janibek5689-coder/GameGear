<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Supply;
use App\Models\User;
use App\Services\RestockAdvisor;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(RestockAdvisor $advisor)
    {
        // Агрегациялық әдістер: count(), sum()
        $stats = [
            'orders' => Order::count(),
            'revenue' => Order::where('status', 'delivered')->sum('total'),
            'customers' => User::where('role', 'customer')->count(),
            'products' => Product::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
            'supplies_on_way' => Supply::where('status', 'ordered')->count(),
        ];

        // Соңғы 7 күндік сатылым (Chart.js үшін)
        $from = Carbon::today()->subDays(6);
        $byDay = Order::where('created_at', '>=', $from)
            ->where('status', '!=', 'cancelled')
            ->get(['total', 'created_at'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m-d'));

        $salesLabels = [];
        $salesTotals = [];
        $salesCounts = [];
        for ($d = $from->copy(); $d->lte(Carbon::today()); $d->addDay()) {
            $key = $d->format('Y-m-d');
            $salesLabels[] = $d->format('d.m');
            $salesTotals[] = (float) ($byDay[$key] ?? collect())->sum('total');
            $salesCounts[] = ($byDay[$key] ?? collect())->count();
        }

        // Мәртебелер бойынша бөліну
        $statusRows = Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
        $statusLabels = [];
        $statusData = [];
        foreach (Order::STATUSES as $key => [$label]) {
            $statusLabels[] = __($label);
            $statusData[] = (int) ($statusRows[$key] ?? 0);
        }

        // Ең көп сатылған 5 тауар
        $topProducts = OrderItem::selectRaw('name, SUM(quantity) as qty, SUM(subtotal) as revenue')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->groupBy('name')
            ->orderByDesc('qty')
            ->take(5)
            ->get();

        $recentOrders = Order::with('user')->latest()->take(6)->get();
        $restock = $advisor->recommendations()->take(5);

        return view('admin.dashboard', compact(
            'stats', 'salesLabels', 'salesTotals', 'salesCounts',
            'statusLabels', 'statusData', 'topProducts', 'recentOrders', 'restock'
        ));
    }

    // СӨЖ: интеллектуалды элемент — ақылды жабдықтау ұсыныстары
    public function restock(RestockAdvisor $advisor)
    {
        $recommendations = $advisor->recommendations();

        return view('admin.restock', compact('recommendations'));
    }
}
