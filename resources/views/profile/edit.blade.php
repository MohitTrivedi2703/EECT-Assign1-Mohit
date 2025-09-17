<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Account') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Profile and Address Update Forms --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password Form --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- NEW: Order History Section --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Order History') }}
                </h2>

                <div class="mt-6 space-y-6">
                    @if($orders->isEmpty())
                        <p class="text-gray-500">You have not placed any orders yet.</p>
                    @else
                        @foreach($orders as $order)
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h3 class="font-semibold">Order #{{ $order->id }}</h3>
                                        <p class="text-sm text-gray-600">Placed on: {{ $order->created_at->format('F d, Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="font-semibold">${{ number_format($order->total_amount, 2) }}</p>
                                        <p class="text-sm text-right capitalize text-gray-600">{{ $order->status }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 border-t pt-4">
                                    <h4 class="font-medium mb-2">Items:</h4>
                                    <ul class="space-y-3">
                                        @foreach($order->items as $item)
                                            <li class="flex items-center text-sm">
                                                <img src="{{ str_starts_with($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 rounded-md mr-4 object-cover">
                                                <div class="flex-grow">
                                                    <span>{{ $item->product->name }}</span>
                                                    <span class="text-gray-500 ml-2">(x{{ $item->quantity }})</span>
                                                </div>
                                                <span class="font-medium">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Delete User Form --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>