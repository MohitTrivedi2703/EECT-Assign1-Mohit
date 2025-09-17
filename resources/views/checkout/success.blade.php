<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Successful!') }}
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-center">
            <h3 class="text-2xl font-semibold text-green-600">Thank you for your order!</h3>
            <p class="text-gray-700 mt-2">Your order has been placed successfully and will be processed shortly.</p>
            <p class="text-gray-600 mt-1">You will pay with Cash on Delivery.</p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</x-app-layout>