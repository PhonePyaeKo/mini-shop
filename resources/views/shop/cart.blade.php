@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-10">

        <h1 class="text-3xl font-bold mb-6">
            Shopping Cart
        </h1>

        @php
            $grandTotal = 0;
        @endphp

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="p-4 text-left">
                            Product
                        </th>

                        <th class="p-4 text-center">
                            Qty
                        </th>

                        <th class="p-4 text-right">
                            Price
                        </th>

                        <th class="p-4 text-right">
                            Total
                        </th>

                        <th class="p-4 text-center">
                            Action
                        </th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($cart as $item)
                        @php
                            $total = $item['price'] * $item['qty'];

                            $grandTotal += $total;
                        @endphp

                        <tr class="border-t">

                            <td class="p-4">

                                <p class="font-medium">
                                    {{ $item['name'] }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ $item['product_code'] }}
                                </p>

                            </td>

                            <td class="text-center">
                                {{ $item['qty'] }}
                            </td>

                            <td class="text-right pr-4">
                                ${{ number_format($item['price'], 2) }}
                            </td>

                            <td class="text-right pr-4">
                                ${{ number_format($total, 2) }}
                            </td>

                            <td class="text-center">

                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">

                                        Remove

                                    </button>

                                </form>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-6 flex justify-end">

            <div class="w-72 bg-white shadow rounded-xl p-6">

                <h3 class="font-bold text-lg">
                    Order Summary
                </h3>

                <div class="flex justify-between mt-4">

                    <span>Total</span>

                    <span class="font-bold">
                        ${{ number_format($grandTotal, 2) }}
                    </span>

                </div>

                <a href="{{ route('checkout') }}" class="block text-center mt-6 bg-green-600 text-white py-3 rounded-lg">

                    Checkout

                </a>

                <div class="mt-4">
                    <a href="{{ route('shop.index') }}" class="text-indigo-600 hover:underline">
                        ← Continue Shopping
                    </a>
                </div>

            </div>

        </div>

    </div>
@endsection
