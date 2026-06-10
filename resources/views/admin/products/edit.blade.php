@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 py-10">

        <div class="max-w-xl mx-auto">

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-6">
                    <h1 class="text-2xl font-bold text-white">
                        Edit Product
                    </h1>

                    <p class="text-orange-100 mt-1">
                        Update product information
                    </p>
                </div>

                <!-- Form -->
                <form action="{{ route('products.update', $product) }}" method="POST" class="p-6 space-y-5">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Product Name
                        </label>

                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Price
                        </label>

                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none">

                        @error('price')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Stock
                        </label>

                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none">

                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4">

                        <a href="{{ route('products.index') }}"
                            class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </a>

                        <button type="submit"
                            class="px-5 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition shadow">
                            Update Product
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection
