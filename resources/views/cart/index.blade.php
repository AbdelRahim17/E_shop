@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Shopping Cart</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (isset($cartItems) && $cartItems->count() > 0)
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cartItems as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if ($item->product->image)
                                                            <img src="/images/{{ $item->product->image }}"
                                                                class="rounded me-3"
                                                                style="width: 60px; height: 60px; object-fit: cover;"
                                                                alt="{{ $item->product->name }}">
                                                        @else
                                                            <div class="bg-secondary text-white text-center rounded me-3"
                                                                style="width: 60px; height: 60px; line-height: 60px;">
                                                                <i class="fas fa-image"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                            <small
                                                                class="text-muted">{{ $item->product->category->name }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="item-price" data-price="{{ $item->product->price }}">
                                                    ${{ number_format($item->product->price, 2) }}
                                                </td>
                                                <td>
                                                    <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                        class="d-inline update-form">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                            min="1" max="{{ $item->product->stock_quantity }}"
                                                            class="form-control quantity-input"
                                                            style="width: 70px; display: inline-block;">
                                                        <button type="submit" class="btn btn-sm btn-primary update-btn">
                                                            <i class="fas fa-sync-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="item-subtotal fw-bold">
                                                    ${{ number_format($item->product->price * $item->quantity, 2) }}
                                                </td>
                                                <td>
                                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to remove this item?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span class="fw-bold cart-subtotal">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span class="text-success">Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="h5">Total:</span>
                                <span class="h5 text-primary cart-total">${{ number_format($total, 2) }}</span>
                            </div>
                            <a href="{{ route('checkout') }}" class="btn btn-success w-100 btn-lg">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-3"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> Start Shopping
                </a>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Update cart via AJAX
            $('.update-form').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let quantity = form.find('input[name="quantity"]').val();
                let row = form.closest('tr');
                let price = parseFloat(row.find('.item-price').data('price'));

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        quantity: quantity,
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'PUT'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update subtotal for this row
                            let subtotal = price * quantity;
                            row.find('.item-subtotal').text('$' + subtotal.toFixed(2));

                            // Update total cart
                            let newTotal = 0;
                            $('.item-subtotal').each(function() {
                                let val = $(this).text().replace('$', '');
                                newTotal += parseFloat(val);
                            });
                            $('.cart-subtotal').text('$' + newTotal.toFixed(2));
                            $('.cart-total').text('$' + newTotal.toFixed(2));

                            // Show success message
                            showToast('success', 'Cart updated successfully!');
                        }
                    },
                    error: function(xhr) {
                        let message = xhr.responseJSON?.message || 'Error updating cart';
                        showToast('error', message);
                    }
                });
            });

            function showToast(type, message) {
                let bgColor = type === 'success' ? '#28a745' : '#dc3545';
                let toast = $(`
            <div style="position: fixed; bottom: 20px; right: 20px; background: ${bgColor}; color: white; padding: 12px 20px; border-radius: 8px; z-index: 9999; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                ${message}
            </div>
        `);
                $('body').append(toast);
                setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
            }
        });
    </script>
@endpush
