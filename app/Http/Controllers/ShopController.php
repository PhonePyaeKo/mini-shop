<?php

namespace App\Http\Controllers;

use App\Jobs\SendTelegramOrderNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\TelegramService;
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
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index');
        }

        $order = DB::transaction(function () use ($request, $cart) {

            $total = collect($cart)->sum(
                fn($item) => $item['price'] * $item['qty']
            );

            $order = Order::create([
                'order_id' => (string) Str::uuid(),
                'order_no' => 'ORD-' . now()->format('Ymd') . '-' . rand(1000, 9999),
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                ]);
            }

            return $order;
        });

        //  load relations for Tele Msg
        $order->load('items.product');

        session()->forget('cart');

        // To build items text
        // $itemsText = "";

        // foreach ($order->items as $item) {
        //     $itemsText .= "• {$item->product->name} x {$item->qty}\n";
        // }

        // For Telegram message
        // TelegramService::send(
        //     "🆕 New Order Received\n" .
        //         "Order: {$order->order_no}\n" .
        //         "Customer: {$order->customer_name}\n" .
        //         "Phone: {$order->phone}\n\n" .
        //         "🛒 Items:\n" .
        //         $itemsText . "\n" .
        //         "💰 Total: {$order->total_amount}\n" .
        //         "📌 Status: {$order->status}"
        // );
        SendTelegramOrderNotification::dispatch($order)
            ->onQueue('telegram');

        return redirect()->route('order.success', $order->id);
    }

    public function success(Order $order)
    {
        return view(
            'shop.success',
            compact('order')
        );
    }
}
