<x-app-layout>

    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                <span class="block">Welcome to Global Dynamics</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                Created by <strong>Mohit Trivedi</strong> (IT Model 1, Enrollment No: <strong>2302031030131</strong>) for EECT Assignment 1. Explore different products and enjoy a simple shopping experience.
            </p>
            <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                <div class="rounded-md shadow">
                    <a href="{{ route('products.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-gray-800 hover:bg-gray-700 md:py-4 md:text-lg md:px-10">
                        Let's Go!
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 text-center mb-8">Fan Favourties</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <a href="{{ route('products.show', $product) }}">
                            @php
                                $imageUrl = str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image);
                            @endphp
                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        </a>
                        <div class="p-6">
                            <h3 class="font-semibold text-lg text-gray-800">{{ $product->name }}</h3>
                            <p class="text-gray-600 mt-2">${{ number_format($product->price, 2) }}</p>
                            <div class="mt-4 flex justify-between items-center">
                                <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:text-indigo-900">View Details</a>
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold rounded hover:bg-gray-700">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 text-center">
            {{-- <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                <span class="block">Welcome to Mohit Store</span>
            </h1> --}}
            <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                Global Dynamics is dedicated to bringing you the best in style and technology. Our mission is to combine quality, affordability, and convenience for a shopping experience you’ll love.
            </p>
        </div>
    </div>

</x-app-layout>