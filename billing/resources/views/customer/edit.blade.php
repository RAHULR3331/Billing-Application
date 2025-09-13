@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<h2>Edit Customer</h2>

<form action="{{ route('customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name">Name</label>
        <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="phone_number">Phone</label>
        <input type="text" name="phone_number" value="{{ old('phone_number', $customer->phone_number) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="address">Address</label>
        <textarea name="address" class="form-control" required>{{ old('address', $customer->address) }}</textarea>
    </div>

    <div class="mb-3">
        <label for="gst_number">GST Number</label>
        <input type="text" name="gst_number" value="{{ old('gst_number', $customer->gst_number) }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Update Customer</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
