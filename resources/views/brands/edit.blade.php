@extends('layouts.app')
@section('content')

    <h2>Edit Brand</h2>
    
    <form action="{{ route('brands.update',$brand->b_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Brand Name</label>
            <input
                type="text"
                name="brand_name"
                class="form-control"
                value="{{ $brand->brand_name }}">
        </div>

        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('brands.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </form>

@endsection