@extends('products.layout')

@section('content')
<h2>Edit Product</h2>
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

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Name:</label>
        <input type="text" name="name" value="{{ $product->name }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Description:</label>
        <textarea class="form-control" name="description">{{ $product->description }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Price:</label>
        <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Quantity:</label>
        <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection