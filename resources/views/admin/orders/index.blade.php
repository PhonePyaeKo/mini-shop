@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-10">

        <h1 class="text-3xl font-bold mb-6">
            Orders
        </h1>

        <table class="w-full bg-white shadow rounded-lg">

            <thead class="bg-gray-100">

                <tr>
                    <th class="p-3 text-left">Order No</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Phone</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Action</th>
                </tr>

            </thead>

            <tbody>

                @foreach ($orders as $order)
                    <tr class="border-t">

                        <td class="p-3">
                            {{ $order->order_no }}
                        </td>

                        <td class="p-3">
                            {{ $order->customer_name }}
                        </td>

                        <td class="p-3">
                            {{ $order->phone }}
                        </td>

                        <td class="p-3">
                            ${{ $order->total_amount }}
                        </td>

                        <td class="p-3">

                            <span
                                class="px-2 py-1 rounded text-white
                                @if ($order->status == 'pending') bg-yellow-500
                                @elseif($order->status == 'confirmed') bg-blue-600
                                @elseif($order->status == 'cancelled') bg-red-600
                                @else bg-green-600 @endif">

                                {{ $order->status }}

                            </span>

                        </td>

                        <td class="p-3">

                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600">

                                View

                            </a>

                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>
@endsection
