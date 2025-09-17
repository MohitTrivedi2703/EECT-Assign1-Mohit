<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 md:flex">
            <div class="md:w-1/2">
                <img src="{{ $product->image ?? 'https://via.placeholder.com/640x480.png?text=No+Image' }}" alt="{{ $product->name }}" class="w-full h-auto object-cover rounded">
            </div>
            <div class="md:w-1/2 md:pl-8 mt-4 md:mt-0">
                <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
                <p class="text-2xl text-gray-700 my-4">${{ number_format($product->price, 2) }}</p>
                <p class="text-gray-600">{{ $product->description }}</p>
                <div class="mt-6">
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>