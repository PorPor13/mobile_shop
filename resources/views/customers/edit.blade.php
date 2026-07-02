@extends('layouts.app')
@section('content')

    <h2>Edit Customer</h2>
    <form action="{{ route('customers.update', 
    $customer->c_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text"
                   name="full_name"
                   class="form-control"
                   value="{{ $customer->full_name }}">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ $customer->phone }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ $customer->email }}">
        </div>

        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            Back
        </a>

    </form>

@endsection