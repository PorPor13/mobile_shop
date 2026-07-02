@extends('layouts.app')
@section('content')

    <h2>Create Brand</h2>
    <form action="{{ route('brands.store') }}" method="POST">
        @csrf
        <div class="mb-3">

            <label>Brand Name</label>
            <input
                type="text"
                name="brand_name"
                class="form-control">
        </div>

        <button class="btn btn-success">
            Save
        </button>

        <a href="{{ route('brands.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </form>

@endsection