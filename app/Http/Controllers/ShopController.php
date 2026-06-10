<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)
            ->latest()
            ->get();

        return view('shop.index', compact('products'));
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail(
            $request->product_id
        );

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'product_code' => $product->product_code,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index');
    }

    public function removeCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return back()
            ->with('success', 'Item removed');
    }

    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('shop.cart', compact('cart'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('shop.index');
        }

        return view('shop.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => ['required', 'string'],
            'phone' => ['required', 'string'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('shop.index');
        }

        $order = DB::transaction(function () use ($request, $cart) {

            $total = collect($cart)->sum(
                fn($item) => $item['price'] * $item['qty']
            );

            $order = Order::create([
                'order_id' => (string) Str::uuid7(),
                'order_no' => 'TEMP',
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            $order->update([
                'order_no' => 'ORD-'
                    . now()->format('Ymd')
                    . '-'
                    . str_pad(
                        $order->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
            ]);

            foreach ($cart as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                ]);

                // Stock Reduce
                $itemProduct = \App\Models\Product::find($item['id']);

                $itemProduct->decrement(
                    'stock',
                    $item['qty']
                );
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()
            ->route('order.success', $order->id);
    }

    public function success(Order $order)
    {
        return view(
            'shop.success',
            compact('order')
        );
    }
}
