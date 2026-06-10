@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">
            Products
        </h1>

        <a href="{{ route('cart.index') }}"
           class="bg-black text-white px-4 py-2 rounded-lg">
            Cart
        </a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

        @foreach($products as $product)

        <div class="border rounded-xl p-5 shadow-sm">

            <div class="mb-4">
                <span
                    class="text-xs bg-gray-100 px-2 py-1 rounded">
                    {{ $product->product_code }}
                </span>
            </div>

            <h2 class="font-semibold text-lg">
                {{ $product->name }}
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                {{ Str::limit($product->description, 80) }}
            </p>

            <div class="mt-4">
                <p class="text-xl font-bold">
                    ${{ number_format($product->price,2) }}
                </p>

                <p class="text-sm text-gray-500">
                    Stock: {{ $product->stock }}
                </p>
            </div>

            <form
                action="{{ route('cart.add') }}"
                method="POST"
                class="mt-4">

                @csrf

                <input
                    type="hidden"
                    name="product_id"
                    value="{{ $product->id }}">

                <button
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">

                    Add To Cart

                </button>
            </form>

        </div>

        @endforeach

    </div>

</div>

@endsection