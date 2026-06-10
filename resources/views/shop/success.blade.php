@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto py-20 text-center">

        <div class="text-6xl mb-4">
            🎉
        </div>

        <h1 class="text-3xl font-bold">
            Order Placed Successfully
        </h1>

        <p class="mt-4 text-gray-600">
            Your order has been received.
        </p>

        <p class="mt-2">
            Order Number:
            <span class="font-bold">
                {{ $order->order_no }}
            </span>
        </p>

        <a href="{{ route('shop.index') }}" class="inline-block mt-8 px-6 py-3 bg-indigo-600 text-white rounded-lg">

            Continue Shopping

        </a>

    </div>
@endsection
