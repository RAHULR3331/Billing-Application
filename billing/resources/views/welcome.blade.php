@extends('layouts.app')

@section('title', 'Welcome - Billing System')

@section('content')
<!-- Hero Section -->
<div class="hero-section bg-gradient-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Welcome to Your Billing System</h1>
                <p class="lead mb-4">Streamline your business operations with our comprehensive billing management solution. Track customers, manage inventory, generate bills, and analyze reports all in one place.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('bill.create') }}" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-plus-circle me-2"></i>Create New Bill 
                    </a>
                    <a href="{{ route('reports.customer') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-chart-line me-2"></i>View Reports
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <i class="fas fa-receipt fa-8x opacity-75"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Grid -->
<div class="container">
    <div class="row g-4 mb-5">
        <!-- Customer Management -->
        <div class="col-lg-3 col-md-6">
            <div class="card action-card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <h5 class="card-title mb-3">Customer Management</h5>
                    <p class="card-text text-muted mb-4">Add new customers and manage existing customer information</p>
                    <div class="d-grid gap-2">
                        <a href="{{ url('/customer/add') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Add Customer
                        </a>
                        <a href="{{ url('/customer/view') }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye me-2"></i>View Customers
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Item Management -->
        <div class="col-lg-3 col-md-6">
            <div class="card action-card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-circle bg-success-light mb-3">
                        <i class="fas fa-box fa-2x text-success"></i>
                    </div>
                    <h5 class="card-title mb-3">Item Management</h5>
                    <p class="card-text text-muted mb-4">Manage your inventory and product catalog efficiently</p>
                    <div class="d-grid gap-2">
                        <a href="{{ url('/item/add') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Add Item
                        </a>
                        <a href="{{ url('/item/view') }}" class="btn btn-outline-success">
                            <i class="fas fa-list me-2"></i>View Items
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing -->
        <div class="col-lg-3 col-md-6">
            <div class="card action-card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-circle bg-info-light mb-3">
                        <i class="fas fa-file-invoice-dollar fa-2x text-info"></i>
                    </div>
                    <h5 class="card-title mb-3">Billing</h5>
                    <p class="card-text text-muted mb-4">Create and manage bills for your customers seamlessly</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('bill.create') }}" class="btn btn-info">
                            <i class="fas fa-plus-circle me-2"></i>Create Bill
                        </a>
                        <a href="#" class="btn btn-outline-info">
                            <i class="fas fa-history me-2"></i>Bill History
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reports -->
        <div class="col-lg-3 col-md-6">
            <div class="card action-card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-circle bg-warning-light mb-3">
                        <i class="fas fa-chart-bar fa-2x text-warning"></i>
                    </div>
                    <h5 class="card-title mb-3">Reports & Analytics</h5>
                    <p class="card-text text-muted mb-4">Generate detailed reports and analyze your business data</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('reports.customer') }}" class="btn btn-warning">
                            <i class="fas fa-users me-2"></i>Customer Report
                        </a>
                        <a href="{{ url('/reports/item') }}" class="btn btn-outline-warning">
                            <i class="fas fa-boxes me-2"></i>Item Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    
</div>

<!-- Custom Styles -->
<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        /* background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>'); */
        opacity: 0.3;
    }
    
    .hero-section .container {
        position: relative;
        z-index: 1;
    }

    .action-card {
        transition: all 0.3s ease;
        border-radius: 15px;
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }

    .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .bg-primary-light { background-color: rgba(0, 123, 255, 0.1); }
    .bg-success-light { background-color: rgba(40, 167, 69, 0.1); }
    .bg-info-light { background-color: rgba(23, 162, 184, 0.1); }
    .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }

    .stat-card {
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1) !important;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
    }
</style>
@endsection