<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Дәріс 14: Order Management
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->with('user')->withCount('items');

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                if (ctype_digit($search)) {
                    $q->where('id', (int) $search);
                }
                $like = '%'.mb_strtolower($search).'%';
                $q->orWhereRaw('LOWER(user_name) LIKE ?', [$like])
                  ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        // with() → N+1 мәселесін болдырмау; withQueryString() → сүзгі беттеуде сақталады
        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);
        $newStatus = $data['status'];

        DB::transaction(function () use ($order, $newStatus) {
            // Race condition-нан қорғау: жазбаны өзгеріс аяқталғанша құлыптау
            $lockedOrder = Order::lockForUpdate()->findOrFail($order->id);

            // Тек рұқсат етілген ауысу (әйтпесе 422)
            abort_unless(in_array($newStatus, Order::allowedNext($lockedOrder->status), true), 422,
                __('Мұндай мәртебе ауысуына рұқсат жоқ.'));

            // Тапсырыс болдырылмаса — тауарларды қоймаға қайтарамыз
            if ($newStatus === 'cancelled') {
                foreach ($lockedOrder->items as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update(['status' => $newStatus]);
        });

        return back()->with('success', __('Тапсырыс №:id мәртебесі: :status', ['id' => $order->id, 'status' => __(Order::STATUSES[$newStatus][0])]));
    }
}
