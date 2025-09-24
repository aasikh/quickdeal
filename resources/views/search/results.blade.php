@extends('layouts.app')

@section('content')
    <h2>Results for "{{ $query }}"</h2>

    @if ($products->count() > 0)
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">₹{{ $product->price }}</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('products.show', $product) }}">View Product</a>
            @endforeach
              
        </div>
    @else
        <p>No products found.</p>
    @endif
@endsection
