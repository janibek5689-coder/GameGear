<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// CRUD: тауарлар
class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount('suppliers');

        if ($search = trim((string) $request->query('q'))) {
            $like = '%'.mb_strtolower($search).'%';
            $query->where(fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(brand) LIKE ?', [$like]));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }
        if ($request->query('stock') === 'low') {
            $query->whereColumn('stock', '<=', 'min_stock');
        }

        $products = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['min_stock' => 5, 'stock' => 0, 'is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $data = $request->safe()->except(['image', 'suppliers']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        $product->suppliers()->sync($this->supplierSync($request));

        return redirect()->route('admin.products.index')->with('success', __('Тауар қосылды.'));
    }

    public function edit(Product $product)
    {
        $product->load('suppliers');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->safe()->except(['image', 'suppliers']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        $product->suppliers()->sync($this->supplierSync($request));

        return redirect()->route('admin.products.index')->with('success', __('Тауар жаңартылды.'));
    }

    public function destroy(Product $product)
    {
        // Тапсырыстарда бар тауарды өшірмей, тек жасырамыз (тарих сақталуы үшін)
        if ($product->orderItems()->exists() || $product->supplies()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('success', __('Тауар тапсырыстарда бар, сондықтан каталогтан жасырылды.'));
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return back()->with('success', __('Тауар жойылды.'));
    }

    // Форма → [supplier_id => [purchase_price, lead_days]] (many-to-many sync)
    private function supplierSync(ProductRequest $request): array
    {
        $sync = [];
        foreach ($request->input('suppliers', []) as $supplierId => $row) {
            if (! empty($row['selected'])) {
                $sync[(int) $supplierId] = [
                    'purchase_price' => $row['purchase_price'] ?? 0,
                    'lead_days' => ($row['lead_days'] ?? null) ?: 7,
                ];
            }
        }

        return $sync;
    }
}
