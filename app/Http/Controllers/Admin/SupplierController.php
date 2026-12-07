<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

// CRUD: жеткізушілер (ШОБ жабдықтау)
class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount(['products', 'supplies']);

        if ($search = trim((string) $request->query('q'))) {
            $like = '%'.mb_strtolower($search).'%';
            $query->where(fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(city) LIKE ?', [$like]));
        }

        $suppliers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.form', ['supplier' => new Supplier()]);
    }

    public function store(SupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()->route('admin.suppliers.index')->with('success', __('Жеткізуші қосылды.'));
    }

    public function edit(Supplier $supplier)
    {
        $supplier->load('products');

        return view('admin.suppliers.form', compact('supplier'));
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return redirect()->route('admin.suppliers.index')->with('success', __('Жеткізуші жаңартылды.'));
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->supplies()->exists()) {
            return back()->with('error', __('Бұл жеткізушіде жабдықтау тарихы бар, жоюға болмайды.'));
        }
        $supplier->delete();

        return back()->with('success', __('Жеткізуші жойылды.'));
    }
}
