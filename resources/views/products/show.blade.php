@extends('products.layout')

@section('content')
<h2>Product Details</h2>
<a class="btn btn-secondary mb-3" href="{{ route('products.index') }}">Back</a>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $product->name }}</h5>
        <p class="card-text"><strong>Description:</strong> {{ $product->description }}</p>
        <p class="card-text"><strong>Price:</strong>PKR{{ number_format($product->price, 2) }}</p>
        <p class="card-text"><strong>Quantity:</strong> {{ $product->quantity }}</p>
    </div>
</div>
@endsection