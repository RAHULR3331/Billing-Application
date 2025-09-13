@extends('layouts.app')

@section('title', 'Items')

@section('content')
<h2>All Items</h2>
<a href="{{ route('items.create') }}" class="btn btn-primary mb-2">Add Item</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>HSN Code</th>
            <th>Item Name</th>
            <th>Price</th>
            <th>GST %</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->hsn_code }}</td>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->gst_percentage }}</td>
            <td>
                <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                {{-- Optional delete button --}}
                @if($item->billItems->count() == 0)
    <form action="{{ route('items.destroy', $item->id) }}" method="POST" style="display:inline-block;">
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
