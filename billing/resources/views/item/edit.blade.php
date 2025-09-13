@extends('layouts.app')

@section('title', 'Edit Item')

@section('content')
<div class="container">
    <h2>Edit Item</h2>

    <form action="{{ route('items.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>HSN Code</label>
            <input type="text" name="hsn_code" value="{{ old('hsn_code', $item->hsn_code) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Item Name</label>
            <input type="text" name="item_name" value="{{ old('item_name', $item->item_name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $item->price) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>GST Percentage</label>
            <input type="number" step="0.01" name="gst_percentage" value="{{ old('gst_percentage', $item->gst_percentage) }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Update Item</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
