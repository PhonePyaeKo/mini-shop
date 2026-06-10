<div>
    <!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
</div>
@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10">

        <h1 class="text-2xl font-bold">
            Order: {{ $order->order_no }}
        </h1>

        <p class="mt-2">
            Customer: {{ $order->customer_name }}
        </p>

        <p>
            Phone: {{ $order->phone }}
        </p>

        <p class="mt-2 font-bold">
            Total: ${{ $order->total_amount }}
        </p>

        <hr class="my-6">

        <h2 class="text-xl font-bold mb-4">
            Items
        </h2>

        @foreach ($order->items as $item)
            <div class="border p-3 mb-2 rounded">

                <p>
                    {{ $item->product->name }}
                </p>

                <p>
                    Qty: {{ $item->qty }}
                </p>

                <p>
                    Price: {{ $item->price }}
                </p>

            </div>
        @endforeach

        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-6">

            @csrf

            <select name="status" class="border p-2 rounded">

                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                    Confirmed
                </option>

                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                    Cancelled
                </option>

            </select>

            <button class="bg-black text-white px-4 py-2 rounded ml-2">
                Update
            </button>

        </form>

    </div>
@endsection
