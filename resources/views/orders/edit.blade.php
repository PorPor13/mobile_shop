@extends('layouts.app')
@section('content')

    <h2>Edit Order</h2>
    <form action="{{ route('orders.update',$order->o_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Customer</label>
            <select name="c_id" class="form-control">

                @foreach($customers as $customer)

                    <option value="{{ $customer->c_id }}"
                        {{ $customer->c_id == $order->c_id ? 'selected' : '' }}>
                        {{ $customer->full_name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Product</label>

            <select name="p_id" class="form-control">

                @foreach($products as $product)

                    <option value="{{ $product->p_id }}"
                        {{ $product->p_id == $order->p_id ? 'selected' : '' }}>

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
                   value="{{ $order->qty }}">
        </div>

        <div class="mb-3">
            <label>Order Date</label>

            <input type="date"
                   name="order_date"
                   class="form-control"
                   value="{{ $order->order_date }}">
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">

                <option value="Pending"
                    {{ $order->status=='Pending' ? 'selected':'' }}>
                    Pending
                </option>

                <option value="Completed"
                    {{ $order->status=='Completed' ? 'selected':'' }}>
                    Completed
                </option>

                <option value="Cancelled"
                    {{ $order->status=='Cancelled' ? 'selected':'' }}>
                    Cancelled
                </option>

            </select>

        </div>

        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('orders.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </form>

@endsection