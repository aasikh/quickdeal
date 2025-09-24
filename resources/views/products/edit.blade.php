@extends('layouts.app')

@section('header')
@endsection

@section('content')
    <form action="{{ route('products.update', $product->id)}}" method="post"  enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        <label>Name:</label><br>
        <input type="text" name="name" value="{{old('$product->name')}}"><br><br>

        <label>Description:</label><br>
        <input type="text" name="description" value="{{old('$product->description')}}"><br><br>

        <label>Price:</label><br>
        <input type="text" name="price" value="{{old('$product->price')}}"><br><br>

        <label>Stock:</label><br>
        <input type="text" name="stock" value="{{old('$product->stock')}}"><br><br>

        <label>Image:</label><br>
        <input type="file" name="image" value="{{old('$product->image')}}"><br><br>

        <button type="submit">Submit</button>
    </form>
@endsection