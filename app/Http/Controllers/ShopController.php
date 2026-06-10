<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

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
}
