@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Checkout</h4>
                    </div>
                    <div class="card-body">
                        @if (isset($cartItems) && $cartItems->count() > 0)
                            <!-- Order Summary -->
                            <div class="mb-4">
                                <h5>Order Summary</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Product</th>
                                                <th>Qty</th>
                                                <th>Price</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($cartItems as $item)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($item->product->image)
                                                                <img src="/images/{{ $item->product->image }}"
                                                                    style="width: 40px; height: 40px; object-fit: cover;"
                                                                    class="rounded me-2">
                                                            @endif
                                                            {{ $item->product->name }}
                                                        </div>
                                                    </td>
                                                    <td class="text-center">{{ $item->quantity }}</td>
                                                    <td class="text-end">
                                                        ${{ number_format($item->product->price * $item->quantity, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="2" class="text-end">Total:</th>
                                                <th class="text-end text-primary h5">${{ number_format($total, 2) }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
                                @csrf

                                <h5 class="mt-4"><i class="fas fa-truck"></i> Shipping Information</h5>
                                <hr>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="shipping_name"
                                            class="form-control @error('shipping_name') is-invalid @enderror" required
                                            value="{{ old('shipping_name', $user->name ?? '') }}">
                                        @error('shipping_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="shipping_email"
                                            class="form-control @error('shipping_email') is-invalid @enderror" required
                                            value="{{ old('shipping_email', $user->email ?? '') }}">
                                        @error('shipping_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                                        <input type="tel" name="shipping_phone"
                                            class="form-control @error('shipping_phone') is-invalid @enderror" required
                                            value="{{ old('shipping_phone') }}">
                                        @error('shipping_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">City <span class="text-danger">*</span></label>
                                        <input type="text" name="shipping_city"
                                            class="form-control @error('shipping_city') is-invalid @enderror" required
                                            value="{{ old('shipping_city') }}">
                                        @error('shipping_city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Address <span class="text-danger">*</span></label>
                                    <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="3"
                                        required>{{ old('shipping_address') }}</textarea>
                                    @error('shipping_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <h5 class="mt-4"><i class="fas fa-credit-card"></i> Payment Method</h5>
                                <hr>

                                <div class="mb-3">
                                    <label class="form-label">Select Payment Method <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_method"
                                        class="form-select @error('payment_method') is-invalid @enderror" required>
                                        <option value="">-- Select Payment Method --</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>💰
                                            Cash on Delivery (Pay when you receive)</option>
                                        <option value="credit_card"
                                            {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>💳 Credit Card
                                            (Visa, Mastercard)</option>
                                        <option value="paypal" {{ old('payment_method') == 'paypal' ? 'selected' : '' }}>📧
                                            PayPal (Pay with PayPal)</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> This is a demo store. No real
                                    payment will be processed.
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-success btn-lg" id="placeOrderBtn">
                                        <i class="fas fa-check-circle"></i> Place Order
                                    </button>
                                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to Cart
                                    </a>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h4>Your cart is empty</h4>
                                <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-shopping-bag"></i> Shop Now
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Disable button on submit to prevent double submission
            document.getElementById('checkoutForm')?.addEventListener('submit', function() {
                const btn = document.getElementById('placeOrderBtn');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                }
            });
        </script>
    @endpush
@endsection
