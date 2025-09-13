<!-- resources/views/customer/create.blade.php -->
@extends('layouts.app')

@section('title', 'Add New Customer')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="mb-1 text-dark fw-bold">Add New Customer</h2>
                    <p class="text-muted mb-0">Create a new customer profile with all required information</p>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>

            <!-- Main Form Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-plus me-2"></i>Customer Information
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ url('/customer/store') }}" method="POST" id="customerForm">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           name="name" 
                                           id="name"
                                           class="form-control" 
                                           placeholder="Enter customer's full name"
                                           required>
                                </div>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" 
                                           name="email" 
                                           id="email"
                                           class="form-control" 
                                           placeholder="customer@example.com"
                                           required>
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="phone_number" class="form-label fw-medium">
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-mobile-alt text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           name="phone_number" 
                                           id="phone_number"
                                           class="form-control" 
                                           placeholder="+1 (555) 123-4567"
                                           required>
                                </div>
                                @error('phone_number')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="gst_number" class="form-label fw-medium">
                                    GST Number <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-receipt text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           name="gst_number" 
                                           id="gst_number"
                                           class="form-control" 
                                           placeholder="Enter GST number"
                                           pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}"
                                           title="Please enter a valid GST number"
                                           required>
                                </div>
                                <small class="text-muted">Format: 22AAAAA0000A1Z5</small>
                                @error('gst_number')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label for="address" class="form-label fw-medium">
                                    Complete Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light align-self-start mt-0">
                                        <i class="fas fa-home text-muted"></i>
                                    </span>
                                    <textarea name="address" 
                                              id="address"
                                              class="form-control" 
                                              rows="3"
                                              placeholder="Enter complete address including street, city, state, and postal code"
                                              required></textarea>
                                </div>
                                @error('address')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <hr class="my-4">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ url('/customers') }}" class="btn btn-outline-secondary px-4">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fas fa-save me-2"></i>Add Customer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for additional styling -->
<style>
.card {
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: none;
    padding: 1.25rem 1.5rem;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #e0e6ed;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease-in-out;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

.input-group-text {
    border-radius: 8px 0 0 8px;
    border-color: #e0e6ed;
    background-color: #f8f9fa;
    width: 45px;
    justify-content: center;
}

.input-group .form-control {
    border-radius: 0 8px 8px 0;
}

.btn {
    border-radius: 8px;
    padding: 0.6rem 1.25rem;
    font-weight: 500;
    transition: all 0.2s ease-in-out;
}

.btn:hover {
    transform: translateY(-1px);
}

.text-primary {
    color: #0d6efd !important;
}

.border-bottom {
    border-color: #e0e6ed !important;
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .d-flex.justify-content-end {
        flex-direction: column;
    }
    
    .d-flex.justify-content-end .btn {
        margin-bottom: 0.5rem;
    }
}
</style>

<!-- JavaScript for form validation and UX improvements -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // GST Number formatting
    const gstInput = document.getElementById('gst_number');
    gstInput.addEventListener('input', function(e) {
        let value = e.target.value.toUpperCase();
        // Remove any characters that are not alphanumeric
        value = value.replace(/[^A-Z0-9]/g, '');
        e.target.value = value;
    });

    // Phone number formatting (basic)
    const phoneInput = document.getElementById('phone_number');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 10) {
            // Basic US phone formatting, adjust as needed
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        }
        e.target.value = value;
    });

    // Form validation feedback
    const form = document.getElementById('customerForm');
    form.addEventListener('submit', function(e) {
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding Customer...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection