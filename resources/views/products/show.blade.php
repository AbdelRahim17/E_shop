@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <a href="/products" class="btn btn-outline-secondary mb-4">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Product Image -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    @if($product->image)
                        <img src="/images/{{ $product->image }}" 
                             class="img-fluid" 
                             alt="{{ $product->name }}" 
                             style="max-height: 400px; object-fit: contain;">
                    @else
                        <div class="bg-secondary text-white text-center py-5">
                            <i class="fas fa-image fa-5x"></i>
                            <p class="mt-2">No Image Available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title">{{ $product->name }}</h1>
                    <p class="text-muted">
                        <i class="fas fa-tag"></i> Category: 
                        <a href="/products/category/{{ $product->category->slug }}">{{ $product->category->name }}</a>
                    </p>
                    
                    <h2 class="text-primary mt-3">${{ number_format($product->price, 2) }}</h2>
                    
                    <div class="mt-3">
                        <span class="badge bg-{{ $product->stock_quantity > 0 ? 'success' : 'danger' }} fs-6">
                            {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                        @if($product->stock_quantity > 0)
                            <span class="text-muted ms-2">{{ $product->stock_quantity }} units available</span>
                        @endif
                    </div>

                    <hr>

                    <h5>Description:</h5>
                    <p class="text-secondary">{{ $product->description }}</p>

                    @if($product->stock_quantity > 0)
                        <!-- Form Method POST (without AJAX) -->
                        <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <label for="quantity" class="form-label">Quantity:</label>
                                    <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock_quantity }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submitBtn">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <button class="btn btn-secondary btn-lg w-100 mt-3" disabled>
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-md-12">
                <h3 class="mb-4">You May Also Like</h3>
            </div>
            @foreach($relatedProducts as $related)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($related->image)
                            <img src="/images/{{ $related->image }}" 
                                 class="card-img-top" 
                                 alt="{{ $related->name }}" 
                                 style="height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white text-center py-3">
                                <i class="fas fa-image fa-2x"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h6 class="card-title">{{ $related->name }}</h6>
                            <p class="card-text text-primary fw-bold">${{ number_format($related->price, 2) }}</p>
                            <a href="/products/{{ $related->slug }}" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@if(session('success'))
    <div class="toast-message" style="position: fixed; bottom: 20px; right: 20px; background: #28a745; color: white; padding: 12px 20px; border-radius: 8px; z-index: 9999;">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            document.querySelector('.toast-message')?.remove();
        }, 3000);
    </script>
@endif

@if(session('error'))
    <div class="toast-message" style="position: fixed; bottom: 20px; right: 20px; background: #dc3545; color: white; padding: 12px 20px; border-radius: 8px; z-index: 9999;">
        {{ session('error') }}
    </div>
    <script>
        setTimeout(() => {
            document.querySelector('.toast-message')?.remove();
        }, 3000);
    </script>
@endif

@push('scripts')
<script>
    // Optional: Add loading effect on form submit
    document.getElementById('addToCartForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    });
</script>
@endpush
@endsection