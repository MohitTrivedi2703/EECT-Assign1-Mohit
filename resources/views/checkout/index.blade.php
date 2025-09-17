<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-fit">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h3>
                @foreach($cart as $id => $details)
                    <div class="flex justify-between items-center border-b py-2">
                        <span>{{ $details['name'] }} (x{{ $details['quantity'] }})</span>
                        <span>${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between items-center font-bold text-lg mt-4">
                    <span>Total</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Shipping and Payment</h3>
                
                {{-- This form will now be handled by Stripe.js --}}
                <form action="{{ route('checkout.store') }}" method="POST" id="payment-form">
                    @csrf
                    
                    <h4 class="font-medium text-gray-800 mb-3">Contact Information</h4>
                    <div>
                        <x-input-label for="shipping_email" :value="__('Email Address')" />
                        {{-- Autofill the email and make it readonly --}}
                        <x-text-input id="shipping_email" class="block mt-1 w-full bg-gray-100" type="email" name="shipping_email" :value="auth()->user()->email" required readonly />
                    </div>

                    <h4 class="font-medium text-gray-800 mt-6 mb-3">Shipping Information</h4>
                    
                    {{-- Name Fields --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="shipping_first_name" :value="__('First Name')" />
                            <x-text-input id="shipping_first_name" class="block mt-1 w-full" type="text" name="shipping_first_name" :value="old('shipping_first_name')" required autofocus />
                            <x-input-error :messages="$errors->get('shipping_first_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="shipping_last_name" :value="__('Last Name')" />
                            <x-text-input id="shipping_last_name" class="block mt-1 w-full" type="text" name="shipping_last_name" :value="old('shipping_last_name')" required />
                            <x-input-error :messages="$errors->get('shipping_last_name')" class="mt-2" />
                        </div>
                    </div>
                    
                    {{-- Address Line 1 --}}
                    <div class="mt-4">
                        <x-input-label for="shipping_address_line_1" :value="__('Address')" />
                        <x-text-input id="shipping_address_line_1" class="block mt-1 w-full" type="text" name="shipping_address_line_1" :value="old('shipping_address_line_1')" required />
                        <x-input-error :messages="$errors->get('shipping_address_line_1')" class="mt-2" />
                    </div>

                    {{-- City, State, Postal Code --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <div>
                            <x-input-label for="shipping_city" :value="__('City')" />
                            <x-text-input id="shipping_city" class="block mt-1 w-full" type="text" name="shipping_city" :value="old('shipping_city')" required />
                            <x-input-error :messages="$errors->get('shipping_city')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="shipping_state" :value="__('State / Province')" />
                            <x-text-input id="shipping_state" class="block mt-1 w-full" type="text" name="shipping_state" :value="old('shipping_state')" required />
                            <x-input-error :messages="$errors->get('shipping_state')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="shipping_postal_code" :value="__('Postal Code')" />
                            <x-text-input id="shipping_postal_code" class="block mt-1 w-full" type="text" name="shipping_postal_code" :value="old('shipping_postal_code')" required />
                            <x-input-error :messages="$errors->get('shipping_postal_code')" class="mt-2" />
                        </div>
                    </div>

                    {{-- Country --}}
                    <div class="mt-4">
                        <x-input-label for="shipping_country" :value="__('Country')" />
                        <x-text-input id="shipping_country" class="block mt-1 w-full" type="text" name="shipping_country" value="India" required />
                        <x-input-error :messages="$errors->get('shipping_country')" class="mt-2" />
                    </div>

                    {{-- Phone Number --}}
                    <div class="mt-4">
                        <x-input-label for="shipping_phone" :value="__('Phone Number')" />
                        <x-text-input id="shipping_phone" class="block mt-1 w-full" type="text" name="shipping_phone" :value="old('shipping_phone')" required />
                        <x-input-error :messages="$errors->get('shipping_phone')" class="mt-2" />
                    </div>


                    <div class="mt-6 border-t pt-4">
                        <h4 class="font-medium text-gray-800">Payment Method</h4>
                        <div class="mt-2 space-y-4">
                            {{-- Credit Card Option --}}
                            <div class="flex items-center">
                                <input id="payment_option_card" name="payment_option" type="radio" value="card" checked class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="payment_option_card" class="ml-3 block text-sm font-medium text-gray-700">
                                    Credit or Debit Card
                                </label>
                            </div>

                            {{-- Stripe Card Element (Initially hidden) --}}
                            <div id="card-payment-form" class="p-4 border rounded-md">
                                <div id="card-element">
                                    </div>
                                <div id="card-errors" role="alert" class="text-red-600 text-sm mt-2"></div>
                            </div>

                            {{-- Cash on Delivery Option --}}
                            <div class="flex items-center">
                                <input id="payment_option_cod" name="payment_option" type="radio" value="cod" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="payment_option_cod" class="ml-3 block text-sm font-medium text-gray-700">
                                    Cash on Delivery (COD)
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Hidden input to store the Stripe PaymentMethod ID --}}
                    <input type="hidden" name="payment_method" id="payment_method">
                    
                    {{-- Hidden input to store the PaymentMethod ID --}}
                    <input type="hidden" name="payment_method" id="payment_method">

                    <div class="flex items-center justify-end mt-6">
                        <x-primary-button id="submit-button">
                            {{ __('Place Order') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Stripe.js Script --}}
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        // --- Elements for showing/hiding the form ---
        const cardPaymentForm = document.getElementById('card-payment-form');
        const paymentOptions = document.querySelectorAll('input[name="payment_option"]');

        paymentOptions.forEach(option => {
            option.addEventListener('change', (event) => {
                if (event.target.value === 'card') {
                    cardPaymentForm.style.display = 'block';
                } else {
                    cardPaymentForm.style.display = 'none';
                }
            });
        });

        // --- Stripe.js Logic ---
        const stripe = Stripe('{{ env('STRIPE_KEY') }}');
        const elements = stripe.elements();
        const style = {
            base: {
                color: '#32325d',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '16px',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        };
        const card = elements.create('card', {style: style});
        card.mount('#card-element');

        card.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });

        const form = document.getElementById('payment-form');
        const submitButton = document.getElementById('submit-button');
        form.addEventListener('submit', async function(event) {
            event.preventDefault(); // Prevent default submission

            const selectedPayment = document.querySelector('input[name="payment_option"]:checked').value;

            // If COD is selected, submit the form directly to the backend
            if (selectedPayment === 'cod') {
                form.submit();
                return;
            }

            // If card is selected, run Stripe logic
            submitButton.disabled = true;

            const { paymentMethod, error } = await stripe.createPaymentMethod({
                type: 'card',
                card: card,
            });

            if (error) {
                const errorElement = document.getElementById('card-errors');
                errorElement.textContent = error.message;
                submitButton.disabled = false;
            } else {
                const paymentMethodInput = document.getElementById('payment_method');
                paymentMethodInput.value = paymentMethod.id;
                form.submit();
            }
        });
    </script>
</x-app-layout>