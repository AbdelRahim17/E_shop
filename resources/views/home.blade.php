@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1 class="display-4">Welcome to E-Shop</h1>
            <p class="lead">Discover amazing products at great prices!</p>
            <a href="/products" class="btn btn-light btn-lg">Shop Now</a>
        </div>
    </div>

    <div class="container py-5">
        <!-- Featured Products -->
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row">
            @forelse($featuredProducts as $product)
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
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-truncate">{{ $product->description }}</p>
                            <p class="card-text h5 text-primary">${{ number_format($product->price, 2) }}</p>
                            <a href="/products/{{ $product->slug }}" class="btn btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No featured products available.</p>
            @endforelse
        </div>

        <!-- Latest Products -->
        <h2 class="text-center my-4">Latest Arrivals</h2>
        <div class="row">
            @forelse($latestProducts as $product)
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
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text h5 text-primary">${{ number_format($product->price, 2) }}</p>
                            <a href="/products/{{ $product->slug }}" class="btn btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No products available.</p>
            @endforelse
        </div>

        <!-- Categories Section -->
        <h2 class="text-center my-4">Shop by Category</h2>
        <div class="row text-center">
            @foreach($categories as $category)
                <div class="col-md-3 col-sm-6 mb-4">
                    <a href="/products/category/{{ $category->slug }}" class="text-decoration-none">
                        <div class="card bg-light shadow-sm">
                            <div class="card-body">
                                <i class="fas fa-tag fa-3x mb-2"></i>
                                <h5 class="card-title">{{ $category->name }}</h5>
                                <p class="card-text">{{ $category->products_count }} Products</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection