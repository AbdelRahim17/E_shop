@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Admin Dashboard</h1>
    
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Products</h5>
                    <h2>{{ $productsCount }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Orders</h5>
                    <h2>{{ $ordersCount }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Users</h5>
                    <h2>{{ $usersCount }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Total Sales</h5>
                    <h2>${{ number_format($totalSales, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg w-100 mb-2">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary btn-lg w-100 mb-2">
                        <i class="fas fa-box"></i> Manage Products
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-success btn-lg w-100">
                        <i class="fas fa-shopping-cart"></i> Manage Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection