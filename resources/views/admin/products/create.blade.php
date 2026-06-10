@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 py-10">

        <div class="max-w-xl mx-auto">

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6">
                    <h1 class="text-2xl font-bold text-white">
                        Create Product
                    </h1>

                    <p class="text-indigo-100 mt-1">
                        Add a new product to your inventory
                    </p>
                </div>

                <!-- Form -->
                <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-5">

                    @csrf

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Product Name
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter product name"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Price
                        </label>

                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="0.00"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Stock
                        </label>

                        <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Available quantity"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div class="flex justify-end gap-3 pt-4">

                        <a href="{{ route('products.index') }}"
                            class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </a>

                        <button type="submit"
                            class="px-5 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow">
                            Create Product
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection
