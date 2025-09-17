<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Browse Our Products') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <a href="{{ route('products.show', $product) }}">
                    <img src="{{ $product->image ?? 'https://via.placeholder.com/640x480.png?text=No+Image' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                </a>
                <div class="p-6">
                    <h3 class="font-semibold text-lg text-gray-800">{{ $product->name }}</h3>
                    <p class="text-gray-600 mt-2">${{ number_format($product->price, 2) }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:text-indigo-900">View Details</a>
                         <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>