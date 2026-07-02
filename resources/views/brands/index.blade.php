@extends('layouts.app')

@section('content')

    <h2>Brand List</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('brands.create') }}" class="btn btn-primary mb-3">
        Add New Brand
    </a>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th width="200">Action</th>
            </tr>

        </thead>

        <tbody>

        @foreach($brands as $brand)

            <tr>

                <td>{{ $brand->b_id }}</td>

                <td>{{ $brand->brand_name }}</td>

                <td>

                    <a href="{{ route('brands.edit',$brand->b_id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('brands.destroy',$brand->b_id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this brand?')">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

    {{ $brands->links() }}

@endsection