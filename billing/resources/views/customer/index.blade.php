@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<h2>All Customers</h2>
<a href="{{ url('/customer/add') }}" class="btn btn-primary mb-2">Add Customer</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>GST Number</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->phone_number }}</td>
            <td>{{ $customer->address }}</td>
            <td>{{ $customer->gst_number }}</td>
            <td>
                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">Edit</a>

                @if($customer->bills->count() == 0)
    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
@else
    <button class="btn btn-sm btn-secondary" disabled>Delete</button>
@endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
