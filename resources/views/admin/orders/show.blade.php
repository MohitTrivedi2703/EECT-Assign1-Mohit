@extends('adminlte::page')

@section('title', 'Order Details')

@section('content_header')
    <h1>Order #{{ $order->id }} Details</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        {{-- Left Column for Order Items and Customer Details --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Order Items</h3></div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Customer & Shipping Details</h3></div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</p>
                    <p><strong>Email:</strong> {{ $order->shipping_email }}</p>
                    <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                    <address class="mt-2 not-italic">
                        <strong>Shipping Address:</strong><br>
                        {{ $order->shipping_address_line_1 }}<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                        {{ $order->shipping_country }}
                    </address>
                </div>
            </div>
        </div>

        {{-- Right Column for Order Summary and Status Update --}}
        <div class="col-md-4">
             <div class="card">
                <div class="card-header"><h3 class="card-title">Order Summary</h3></div>
                <div class="card-body">
                    <h5 class="card-title mb-3">Payment Details</h5>
                    <p><strong>Payment Method:</strong> <span class="badge {{ $order->payment_method == 'card' ? 'badge-success' : 'badge-warning' }}">{{ strtoupper($order->payment_method) }}</span></p>
                    <p><strong>Payment Status:</strong> <span class="badge {{ $order->payment_status == 'paid' ? 'badge-success' : 'badge-info' }}">{{ ucfirst($order->payment_status) }}</span></p>
                    @if($order->stripe_payment_intent_id)
                        <p><strong>Stripe Transaction:</strong> 
                            <a href="https://dashboard.stripe.com/test/payments/{{ $order->stripe_payment_intent_id }}" target="_blank" rel="noopener noreferrer">
                                {{ $order->stripe_payment_intent_id }} <i class="fas fa-external-link-alt fa-xs"></i>
                            </a>
                        </p>
                    @endif
                    <hr>
                    <p class="h4 mt-3"><strong>Total: ${{ number_format($order->total_amount, 2) }}</strong></p>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3 class="card-title">Update Status</h3></div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop