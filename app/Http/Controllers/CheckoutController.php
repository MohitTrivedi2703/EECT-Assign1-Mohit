<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        // Basic validation for all orders
        $request->validate([
            'shipping_first_name' => 'required|string|max:255',
            'shipping_last_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address_line_1' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:255',
            'payment_option' => 'required|in:card,cod',
        ]);

        // Conditional validation for Stripe payment
        if ($request->payment_option == 'card') {
            $request->validate(['payment_method' => 'required|string']);
        }

        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // --- LOGIC FOR CARD PAYMENT ---
        if ($request->payment_option == 'card') {
            try {
                Stripe::setApiKey(env('STRIPE_SECRET'));

                $paymentIntent = PaymentIntent::create([
                    'amount' => $total * 100,
                    'currency' => 'usd',
                    'payment_method' => $request->payment_method,
                    'confirmation_method' => 'manual',
                    'confirm' => true,
                    'return_url' => route('checkout.success'),
                ]);

                if ($paymentIntent->status == 'succeeded') {
                    $paymentStatus = 'paid';
                    $stripePaymentId = $paymentIntent->id;
                } else {
                    return back()->with('error', 'Payment failed. Please try again.');
                }

            } catch (\Stripe\Exception\CardException $e) {
                return back()->with('error', $e->getError()->message);
            } catch (\Exception $e) {
                return back()->with('error', 'An unexpected error occurred. Please try again.');
            }
        } 
        // --- LOGIC FOR COD PAYMENT ---
        else {
            $paymentStatus = 'pending';
            $stripePaymentId = null;
        }

        // Create the order (this part is now common for both payment methods)
        $order = Order::create([
            'user_id' => Auth::id(),
            'shipping_email' => $request->shipping_email,
            'shipping_phone' => $request->shipping_phone,
            'shipping_first_name' => $request->shipping_first_name,
            'shipping_last_name' => $request->shipping_last_name,
            'shipping_address_line_1' => $request->shipping_address_line_1,
            'shipping_city' => $request->shipping_city,
            'shipping_state' => $request->shipping_state,
            'shipping_postal_code' => $request->shipping_postal_code,
            'shipping_country' => $request->shipping_country,
            'total_amount' => $total,
            'status' => 'processing', // Default status for new orders
            'payment_method' => $request->payment_option,
            'payment_status' => $paymentStatus,
            'stripe_payment_intent_id' => $stripePaymentId,
        ]);

        foreach ($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('checkout.success')->with('success', 'Order placed successfully!');
    }
}