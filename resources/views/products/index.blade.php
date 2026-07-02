@extends('layouts.app')
@section('content')

    <h2>Product List</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
        Add New Product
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
                <th>Product Name</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Image</th>
                <th>Brand</th>
                <th width="200">Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->p_id }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->qty }}</td>

                <td>
                    @if($product->image)
                        <img src="{{ asset('product_images/'.$product->image) }}"
                            width="80"
                            height="80"
                            style="object-fit:cover;border-radius:5px;">
                    @else
                        No Image
                    @endif
                </td>
                <td>{{ $product->brand->brand_name ?? 'No Brand' }}</td>

                <td>
                    <a href="{{ route('products.edit', $product->p_id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product->p_id) }}"
                          method="POST"
                          style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this product?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $products->links() }}

@endsection