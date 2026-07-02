@extends('layouts.app')
@section('content')

    <h2>Edit Product</h2>
    <form action="{{ route('products.update',$product->p_id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Product Name</label>
            <input type="text"
                   name="product_name"
                   class="form-control"
                   value="{{ $product->product_name }}">
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   class="form-control"
                   value="{{ $product->price }}">
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number"
                   name="qty"
                   class="form-control"
                   value="{{ $product->qty }}">
        </div>

        <div class="mb-3">
            <label>Brand</label>

            <select name="b_id" class="form-control">

                @foreach($brands as $brand)

                    <option value="{{ $brand->b_id }}"
                        {{ $brand->b_id == $product->b_id ? 'selected' : '' }}>

                        {{ $brand->brand_name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label>Current Image</label>

            <br>

            @if($product->image)

                <img src="{{ asset('product_images/'.$product->image) }}"
                     width="120"
                     class="img-thumbnail">

            @else

                <p>No Image</p>

            @endif

        </div>

        <div class="mb-3">

            <label>Choose New Image</label>

            <input type="file"
                   name="image"
                   class="form-control">

        </div>

        <button class="btn btn-primary">

            Update

        </button>

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">

            Back

        </a>

    </form>

@endsection