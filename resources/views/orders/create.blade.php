@extends('layouts.app')
@section('content')

    <h2>Create Order</h2>
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Customer</label>
            <select name="c_id" class="form-control" required>
                <option value="">-- Select Customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->c_id }}">
                        {{ $customer->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Product</label>
            <select name="p_id" class="form-control" required>
                <option value="">-- Select Product --</option>
                @foreach($products as $product)
                    <option value="{{ $product->p_id }}">
                        {{ $product->product_name }} (${{ $product->price }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number"
                   name="qty"
                   class="form-control"
                   min="1"
                   required>
        </div>

        <div class="mb-3">
            <label>Order Date</label>
            <input type="date"
                   name="order_date"
                   class="form-control"
                   value="{{ date('Y-m-d') }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <button class="btn btn-success">
            Save
        </button>

        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            Back
        </a>

    </form>

@endsection