@extends('layouts.app')

@section('content')

<!-- Dashboard Header -->
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <h2 class="h3 mb-0 text-gray-800 fw-bold">Mobile Shop Dashboard</h2>
    <span class="text-muted small fw-medium">{{ now()->format('F d, Y') }}</span>
</div>

<!-- Cards Row -->
<div class="row g-4">

    <!-- Total Brands Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('brands.index') }}" class="text-decoration-none dashboard-card-link">
            <div class="card h-100 border-0 shadow-sm dashboard-card" style="border-left: 4px solid #4e73df !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05rem;">
                                Total Brands
                            </div>
                            <h2 class="h2 mb-0 fw-bold text-gray-800">{{ $totalBrands }}</h2>
                        </div>
                        <div class="bg-light p-3 rounded-circle text-primary">
                            <i class="fas fa-tags fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Products Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('products.index') }}" class="text-decoration-none dashboard-card-link">
            <div class="card h-100 border-0 shadow-sm dashboard-card" style="border-left: 4px solid #1cc88a !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05rem;">
                                Total Products
                            </div>
                            <h2 class="h2 mb-0 fw-bold text-gray-800">{{ $totalProducts }}</h2>
                        </div>
                        <div class="bg-light p-3 rounded-circle text-success">
                            <i class="fa-solid fa-barcode fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Customers Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('customers.index') }}" class="text-decoration-none dashboard-card-link">
            <div class="card h-100 border-0 shadow-sm dashboard-card" style="border-left: 4px solid #f6c23e !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05rem;">
                                Total Customers
                            </div>
                            <h2 class="h2 mb-0 fw-bold text-gray-800">{{ $totalCustomers }}</h2>
                        </div>
                        <div class="bg-light p-3 rounded-circle text-warning">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Orders Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('orders.index') }}" class="text-decoration-none dashboard-card-link">
            <div class="card h-100 border-0 shadow-sm dashboard-card" style="border-left: 4px solid #e74a3b !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05rem;">
                                Total Orders
                            </div>
                            <h2 class="h2 mb-0 fw-bold text-gray-800">{{ $totalOrders }}</h2>
                        </div>
                        <div class="bg-light p-3 rounded-circle text-danger">
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

<!-- CSS  -->
<style>
    .dashboard-card {
        transition: all 0.25s ease-in-out;
    }
    .dashboard-card-link:hover .dashboard-card {
        transform: translateY(-4px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1) !important;
    }
    .text-gray-800 {
        color: #2d3748;
    }
</style>

@endsection