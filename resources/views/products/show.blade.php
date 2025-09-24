@extends('layouts.app')

@section('header')
@endsection

@section('content')
<div class="row">
    <div class="col-lg-6">
        <img src="{{ asset('storage/'. $product->image)}}" class="img-fluid" alt="">
    </div>
    <div class="col-lg-6">
        <p> {{$product->name}} </p>
        <p> {{$product->description}} </p>
        <p> ₹{{ $product->price }} </p>
       
        <form action="{{ route('cart.add', $product)}}" method="post">
            @csrf 
            <button class="btn btn-success"> Add to cart</button>
        </form>
    </div>
</div>
@endsection
