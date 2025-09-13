@extends('layouts.app')

@section('title', 'Customer Sales Report')

@section('content')
<div class="container mt-5">
    <h2>📊 Customer Sales Report</h2>
    <form action="{{ route('reports.customer.generate') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-4">
            <label>From Date</label>
            <input type="date" name="from" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label>To Date</label>
            <input type="date" name="to" class="form-control" required>
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary">Generate Report</button>
            <a href="{{ url('/') }}" class="btn btn-secondary">⬅ Back</a>  
        </div>
    </form>
</div>
@endsection
