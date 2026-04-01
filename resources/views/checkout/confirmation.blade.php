@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <i class="fas fa-check-circle fa-3x"></i>
                        <h3 class="mb-0 mt-2">Order Confirmed!</h3>
                    </div>
                    <div class="card-body text-center">
                        <h4>Thank you for your order!</h4>
                        <p class="lead">Your order number is:</p>
                        <h2 class="text-primary">{{ $order->order_number }}</h2>

                        <div class="alert alert-info mt-4">
                            <i class="fas fa-envelope"></i> A confirmation email has been sent to
                            {{ $order->shipping_email }}
                        </div>

                        <hr>

                        <h5>Order Summary</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product_name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->subtotal, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end">Total:</th>
                                        <th class="text-primary">${{ number_format($order->total_amount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <h5 class="mt-4">Shipping Details</h5>
                        <p>
                            <strong>{{ $order->shipping_name }}</strong><br>
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_city }}<br>
                            Phone: {{ $order->shipping_phone }}
                        </p>

                        <div class="mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
