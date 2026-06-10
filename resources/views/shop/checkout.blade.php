@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto py-10 px-4">

        <h1 class="text-3xl font-bold mb-8">
            Checkout
        </h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">

            @csrf

            <div>
                <label class="block mb-2">
                    Customer Name
                </label>

                <input type="text" name="customer_name" required class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Phone Number
                </label>

                <input type="text" name="phone" required class="w-full border rounded-lg p-3">
            </div>

            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg">

                Place Order

            </button>

        </form>

    </div>
@endsection
