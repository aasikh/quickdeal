@extends('layouts.app')

@section('content')
   
<section class="container-fluid position-relative">
  <!-- Full width background image -->
  <img src="{{ asset('storage/images/banner.jpg') }}"
       class="w-100 object-fit-cover"
       style="height: 80vh;"
       alt="E-commerce Banner">

  <!-- Left-aligned overlay text -->
  <div class="position-absolute top-50 start-0 translate-middle-y text-white bg-dark bg-opacity-50 p-5 rounded" style="max-width: 500px; margin-left: 5%;">
    <h1 class="display-4 fw-bold text-start">Welcome to QuickDeal</h1>
    <p class="lead text-start">Find the best deals on your favorite products</p>
    <a href="{{ route('products.index') }}" class="btn btn-warning btn-lg mt-3">Start Shopping</a>
  </div>
</section> 
<!-- product section-->    
  
<section class="container my-5">
     <h2 class="display-5 fw-bold text-center mb-3">Start Exploring Our Best Deals</h2>
  <p class="lead text-center mb-4">Quality products at unbeatable prices — find what you love!</p>

    <div class="row row-cols-1 row-cols-md-3 g-4">
     
       @foreach($products as $product)
       <div class="col-md-3 text-center mb-4">
        <div class="card h-100 shadow-sm">
           <img class="img-fluid" style="height:200px; object-fit:contain;" src="{{asset('storage/'. $product->image)}}" alt="image is not visible">
           <h5 class="card-title"> {{$product->name}} </h5>
           <p class="card-text text-primary fw-bold"> {{$product->price}} </p>
          <form action="{{ route('cart.add', $product->id)}}" method="post" style="display:inline;">
            @csrf 
            <button class="btn btn-success text-center mb-3" type="submit">Add to cart</button>
          </form>
        </div>
      </div>
       @endforeach
    
    </div>
</section>
@endsection
