@extends('layouts.app')
@section('content')

<h2>Customer List</h2>
<a href="{{ route('customers.create') }}" 
class="btn btn-primary mb-3"> 
    Add New Customer
</a>
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif
<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th width="180">Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->c_id }}</td>
            <td>{{ $customer->full_name }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->email }}</td>

            <td>
                <a href="{{ route('customers.edit', $customer->c_id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('customers.destroy', $customer->c_id) }}"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this customer?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-3">
    {{ $customers->links() }}
</div>

@endsection