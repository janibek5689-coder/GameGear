<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SupplyRequest;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Supply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Жабдықтау: жеткізушіге тапсырыс → қоймаға қабылдау
class SupplyController extends Controller
{
    public function index(Request $request)
    {
        $query = Supply::with(['product', 'supplier', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('supplier')) {
            $query->where('supplier_id', $request->integer('supplier'));
        }

        $supplies = $query->latest()->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.supplies.index', compact('supplies', 'suppliers'));
    }

    public function create(Request $request)
    {
        $products = Product::with('suppliers')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        // ИИ-ұсыныстан келгенде форманы алдын ала толтыру
        $prefill = [
            'product_id' => $request->integer('product') ?: null,
            'supplier_id' => $request->integer('supplier') ?: null,
            'quantity' => $request->integer('qty') ?: null,
            'unit_cost' => null,
        ];
        if ($prefill['product_id'] && $prefill['supplier_id']) {
            $pivot = $products->firstWhere('id', $prefill['product_id'])
                ?->suppliers->firstWhere('id', $prefill['supplier_id']);
            $prefill['unit_cost'] = $pivot?->pivot->purchase_price;
        }

        return view('admin.supplies.create', compact('products', 'suppliers', 'prefill'));
    }

    public function store(SupplyRequest $request)
    {
        Supply::create($request->validated() + [
            'user_id' => $request->user()->id,
            'status' => 'ordered',
        ]);

        return redirect()->route('admin.supplies.index')->with('success', __('Жеткізушіге тапсырыс жасалды.'));
    }

    // Тауар келді → қоймаға қабылдау (stock артады), бір транзакцияда
    public function receive(Supply $supply)
    {
        DB::transaction(function () use ($supply) {
            $locked = Supply::lockForUpdate()->findOrFail($supply->id);
            abort_unless($locked->status === 'ordered', 422, __('Бұл жабдықтау бұрын өңделген.'));

            Product::whereKey($locked->product_id)->increment('stock', $locked->quantity);
            $locked->update(['status' => 'received', 'received_at' => now()]);
        });

        return back()->with('success', __('Тауар қоймаға қабылданды (+:qty дана).', ['qty' => $supply->quantity]));
    }

    public function cancel(Supply $supply)
    {
        abort_unless($supply->status === 'ordered', 422);
        $supply->update(['status' => 'cancelled']);

        return back()->with('success', __('Жабдықтау болдырылмады.'));
    }
}
