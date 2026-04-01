@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Checkout</h4>
                </div>
                <div class="card-body">
                    @if(isset($cartItems) && $cartItems->count() > 0)
                        <!-- Order Summary -->
                        <div class="mb-4">
                            <h5>Order Summary</h5>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
    <tr>
        <td class="d-flex align-items-center">
            @if($item->product->image)
                <img src="/images/{{ $item->product->image }}" 
                     style="width: 50px; height: 50px; object-fit: cover;" 
                     class="rounded me-2">
            @endif
            {{ $item->product->name }}
        </td>
        <td>{{ $item->quantity }}</td>
        <td>${{ number_format($item->product->price * $item->quantity, 2) }}</td>
    </tr>
@endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" class="text-end">Total:</th>
                                            <th class="text-primary h5">${{ number_format($total, 2) }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        
                        <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
                            @csrf
                            
                            <h5>Shipping Information</h5>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="shipping_name" class="form-control" required value="{{ old('shipping_name', $user->name ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="shipping_email" class="form-control" required value="{{ old('shipping_email', $user->email ?? '') }}">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Phone *</label>
                                    <input type="tel" name="shipping_phone" class="form-control" required value="{{ old('shipping_phone') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="shipping_city" class="form-control" required value="{{ old('shipping_city') }}">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address *</label>
                                <textarea name="shipping_address" class="form-control" rows="3" required>{{ old('shipping_address') }}</textarea>
                            </div>
                            
                            <h5 class="mt-4">Payment Method</h5>
                            
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <div class="card payment-method {{ old('payment_method') == 'cash' ? 'border-primary' : '' }}" style="cursor: pointer;" onclick="selectMethod('cash')">
                                            <div class="card-body text-center">
                                                <i class="fas fa-money-bill-wave fa-3x text-success"></i>
                                                <h6 class="mt-2">Cash on Delivery</h6>
                                                <small>Pay when you receive</small>
                                                <input type="radio" name="payment_method" value="cash" class="d-none" {{ old('payment_method') == 'cash' ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="card payment-method {{ old('payment_method') == 'credit_card' ? 'border-primary' : '' }}" style="cursor: pointer;" onclick="selectMethod('credit_card')">
                                            <div class="card-body text-center">
                                                <i class="fas fa-credit-card fa-3x text-primary"></i>
                                                <h6 class="mt-2">Credit Card</h6>
                                                <small>Visa, Mastercard</small>
                                                <input type="radio" name="payment_method" value="credit_card" class="d-none" {{ old('payment_method') == 'credit_card' ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="card payment-method {{ old('payment_method') == 'paypal' ? 'border-primary' : '' }}" style="cursor: pointer;" onclick="selectMethod('paypal')">
                                            <div class="card-body text-center">
                                                <i class="fab fa-paypal fa-3x text-info"></i>
                                                <h6 class="mt-2">PayPal</h6>
                                                <small>Pay with PayPal</small>
                                                <input type="radio" name="payment_method" value="paypal" class="d-none" {{ old('payment_method') == 'paypal' ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('payment_method')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Credit Card Details -->
                            <div id="creditCardDetails" style="display: none;" class="mt-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>Card Details</h6>
                                        <div class="mb-2">
                                            <label class="form-label">Card Number</label>
                                            <input type="text" name="card_number" class="form-control" placeholder="1234 5678 9012 3456">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Card Holder Name</label>
                                                <input type="text" name="card_name" class="form-control" placeholder="John Doe">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Expiry (MM/YY)</label>
                                                <input type="text" name="card_expiry" class="form-control" placeholder="12/25">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">CVV</label>
                                                <input type="text" name="card_cvv" class="form-control" placeholder="123">
                                            </div>
                                        </div>
                                        <small class="text-muted">Demo: Any numbers work for testing</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle"></i> Place Order
                                </button>
                                <a href="/cart" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Cart
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                            <h4>Your cart is empty</h4>
                            <a href="/products" class="btn btn-primary mt-3">Shop Now</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function selectMethod(method) {
    // Update radio buttons
    $('input[name="payment_method"]').prop('checked', false);
    $(`input[name="payment_method"][value="${method}"]`).prop('checked', true);
    
    // Update card styling
    $('.payment-method').removeClass('border-primary');
    $(`.payment-method:has(input[value="${method}"])`).addClass('border-primary');
    
    // Show/hide credit card details
    if (method === 'credit_card') {
        $('#creditCardDetails').show();
    } else {
        $('#creditCardDetails').hide();
    }
}

// Trigger on page load if method already selected
@if(old('payment_method'))
    selectMethod('{{ old('payment_method') }}');
@endif
</script>
@endpush
@endsection