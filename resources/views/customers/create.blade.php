@extends('layouts.app')
@section('content')

    <h2>Create Customer</h2>
    <form action="{{ route('customers.store') }}" 
    method="POST">
        @csrf
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text"
                   name="full_name"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   required>
        </div>

        <button class="btn btn-success">
            Save
        </button>

        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            Back
        </a>

    </form>

@endsection