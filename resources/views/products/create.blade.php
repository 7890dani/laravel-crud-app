@extends('products.layout')

@section('content')
<h2>Add New Product</h2>
<a class="btn btn-secondary mb-3" href="{{ route('products.index') }}">Back</a>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Name:</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Description:</label>
        <textarea class="form-control" name="description">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Price:</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Quantity:</label>
        <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}">
    </div>
    <button type="submit" class="btn btn-success">Submit</button>
</form>
@endsection