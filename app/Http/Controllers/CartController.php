<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Зертхана 13: Cart & Checkout
class CartController extends Controller
{
    public const MAX_QTY = 20;

    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Product $product)
    {
        abort_unless($product->is_active, 404);

        $cart = session()->get('cart', []);
        $newQty = ($cart[$product->id]['quantity'] ?? 0) + 1;

        if ($newQty > min(self::MAX_QTY, $product->stock)) {
            return back()->with('error', __('«:name» тауарын бұдан көп қосу мүмкін емес (қоймада: :stock).', ['name' => $product->name, 'stock' => $product->stock]));
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', __('«:name» себетке қосылды.', ['name' => $product->name]));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.self::MAX_QTY],
        ]);

        $cart = session()->get('cart', []);
        abort_unless(isset($cart[$product->id]), 404);

        if ($validated['quantity'] > $product->stock) {
            return back()->with('error', __('Қоймада тек :stock дана бар.', ['stock' => $product->stock]));
        }

        $cart[$product->id]['quantity'] = $validated['quantity'];
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', __('Саны жаңартылды.'));
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        unset($cart[$product->id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', __('Тауар себеттен өшірілді.'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        abort_if(empty($cart), 422, __('Себет бос.'));

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('checkout', compact('cart', 'total'));
    }

    public function placeOrder(CheckoutRequest $request)
    {
        $cart = session()->get('cart', []);
        abort_if(empty($cart), 422, __('Себет бос.'));

        try {
            $order = DB::transaction(function () use ($request, $cart) {
                $total = 0;
                $lines = [];

                foreach ($cart as $productId => $item) {
                    // Бағаны браузерден емес, дерекқордан қайта оқимыз; қатарды құлыптаймыз
                    $product = Product::lockForUpdate()->findOrFail($productId);
                    $quantity = (int) $item['quantity'];
                    abort_if($quantity < 1 || $quantity > self::MAX_QTY, 422);

                    if ($product->stock < $quantity) {
                        throw new InsufficientStockException(__('«:name» қоймада жеткіліксіз (бар: :stock).', ['name' => $product->name, 'stock' => $product->stock]));
                    }

                    $subtotal = $product->price * $quantity;
                    $total += $subtotal;

                    $lines[] = [
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ];

                    $product->decrement('stock', $quantity); // қоймадан шегеру
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'user_name' => $request->user_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'payment' => $request->payment,
                    'total' => $total,
                    'status' => 'pending',
                ]);

                $order->items()->createMany($lines);

                return $order;
            });
        } catch (InsufficientStockException $e) {
            // транзакция rollback болды, себет сақталып қалады
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // Себетті тек транзакция сәтті аяқталғаннан кейін тазалаймыз
        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', __('Тапсырыс №:id қабылданды!', ['id' => $order->id]));
    }
}
