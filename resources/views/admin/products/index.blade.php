@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 p-8">

        <div class="max-w-6xl mx-auto">

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white">
                            Product Management
                        </h1>
                        <p class="text-indigo-100 text-sm mt-1">
                            Manage your products easily
                        </p>
                    </div>

                    <a href="{{ route('products.create') }}"
                        class="bg-white text-indigo-600 font-semibold px-5 py-2.5 rounded-xl shadow hover:scale-105 transition">
                        + Add Product
                    </a>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">

                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                    Product
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                    Price
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                    Stock
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($products as $product)
                                <tr class="border-b hover:bg-indigo-50 transition">

                                    <td class="px-6 py-5">
                                        <div>
                                            <h3 class="font-semibold text-gray-800">
                                                {{ $product->name }}
                                            </h3>

                                            <p class="text-xs text-gray-500">
                                                {{ $product->product_code }}
                                            </p>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5 font-medium text-green-600">
                                        ${{ number_format($product->price, 2) }}
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($product->stock > 10)
                                            <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                In Stock ({{ $product->stock }})
                                            </span>
                                        @elseif($product->stock > 0)
                                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                                Low Stock ({{ $product->stock }})
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                Out of Stock
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex justify-center gap-3">

                                            <a href="{{ route('products.edit', $product) }}"
                                                class="px-4 py-2 rounded-lg bg-amber-500 text-white hover:bg-amber-600 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                onsubmit="return confirm('Delete this product?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-16">
                                        <div class="text-gray-400">
                                            <div class="text-5xl mb-3">
                                                📦
                                            </div>

                                            <h3 class="text-lg font-semibold">
                                                No Products Found
                                            </h3>

                                            <p class="text-sm mt-1">
                                                Create your first product.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>
@endsection
