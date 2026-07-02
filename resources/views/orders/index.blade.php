@extends('layouts.app')
@section('content')

    <h2>Order List</h2>
    <a href="{{ route('orders.create') }}"
     class="btn btn-primary mb-3">
        Add New Order
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Price</th>
                <th>Order Date</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->o_id }}</td>
                <td>{{ $order->customer->full_name ?? 'No Customer' }}</td>
                <td>{{ $order->product->product_name ?? 'No Product' }}</td>
                <td>{{ $order->qty }}</td>
                <td>${{ number_format($order->total_price, 2) }}</td>
                <td>{{ $order->order_date }}</td>
                <td>{{ $order->status }}</td>

                <td>
                    <a href="{{ route('orders.edit', $order->o_id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('orders.destroy', $order->o_id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this order?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $orders->links() }}

@endsection