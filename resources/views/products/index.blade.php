@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4">Our Products</h1>
    
    <!-- Categories Filter -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group flex-wrap">
                <a href="/products" class="btn btn-outline-primary mb-2 {{ !isset($category) ? 'active' : '' }}">All</a>
                @foreach($categories as $cat)
                    <a href="/products/category/{{ $cat->slug }}" class="btn btn-outline-secondary mb-2 {{ isset($category) && $category->id == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($product->image)
                        <img src="/images/{{ $product->image }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }}" 
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white text-center py-5">
                            <i class="fas fa-image fa-3x"></i>
                            <p>No Image</p>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-truncate">{{ $product->description }}</p>
                        <p class="card-text h5 text-primary">${{ number_format($product->price, 2) }}</p>
                        <p class="text-muted small">Category: {{ $product->category->name }}</p>
                        <a href="/products/{{ $product->slug }}" class="btn btn-outline-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No products available.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection