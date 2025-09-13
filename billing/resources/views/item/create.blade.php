<!-- resources/views/item/create.blade.php -->
@extends('layouts.app')

@section('title', 'Add New Item')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="mb-1 text-dark fw-bold">Add New Item</h2>
                    <p class="text-muted mb-0">Create a new item with pricing and tax information</p>
                </div>
                <a href="{{ url('/items') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Items
                </a>
            </div>

            <!-- Main Form Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-box me-2"></i>Item Information
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ url('/item/store') }}" method="POST" id="itemForm">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="hsn_code" class="form-label fw-medium">
                                    HSN Code <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-barcode text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           name="hsn_code" 
                                           id="hsn_code"
                                           class="form-control" 
                                           placeholder="Enter HSN code"
                                           required>
                                </div>
                                @error('hsn_code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="item_name" class="form-label fw-medium">
                                    Item Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-tag text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           name="item_name" 
                                           id="item_name"
                                           class="form-control" 
                                           placeholder="Enter item name"
                                           required>
                                </div>
                                @error('item_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="price" class="form-label fw-medium">
                                    Price <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-rupee-sign text-muted"></i>
                                    </span>
                                    <input type="number" 
                                           step="0.01"
                                           name="price" 
                                           id="price"
                                           class="form-control" 
                                           placeholder="Enter price"
                                           min="0"
                                           required>
                                </div>
                                @error('price')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="gst_percentage" class="form-label fw-medium">
                                    GST % <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-percentage text-muted"></i>
                                    </span>
                                    <select name="gst_percentage" 
                                            id="gst_percentage"
                                            class="form-select" 
                                            required>
                                        <option value="">-- Select GST --</option>
                                        <option value="0">0%</option>
                                        <option value="5">5%</option>
                                        <option value="12">12%</option>
                                        <option value="18">18%</option>
                                        <option value="28">28%</option>
                                    </select>
                                </div>
                                @error('gst_percentage')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <hr class="my-4">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ url('/items') }}" class="btn btn-outline-secondary px-4">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fas fa-save me-2"></i>Save Item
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

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #e0e6ed;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease-in-out;
}

.form-control:focus, .form-select:focus {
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

.input-group .form-control,
.input-group .form-select {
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
    // HSN Code formatting
    const hsnInput = document.getElementById('hsn_code');
    hsnInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        if (value.length > 8) {
            value = value.substring(0, 8);
        }
        e.target.value = value;
    });

    // Price formatting
    const priceInput = document.getElementById('price');
    priceInput.addEventListener('input', function(e) {
        let value = parseFloat(e.target.value);
        if (value < 0) {
            e.target.value = 0;
        }
    });

    // Form validation feedback
    const form = document.getElementById('itemForm');
    form.addEventListener('submit', function(e) {
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving Item...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection