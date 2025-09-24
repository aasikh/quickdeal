
    @extends('layouts.app')

    @section('header')
    <h2> All Products </h2>
    @endsection

    @section('content')
    <a href="{{ route('products.create') }}" style="color:green;">+ Add Product</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Image" width="70">
                    @else
                        No Image
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}">Edit</a>
           
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>

                    <a href="{{ route('products.show', $product) }}">View</a>

                </td>
                <td>
                    <form action="{{ route('cart.add', $product->id)}}" method="post" style="display:inline">
                        @csrf 
                       
                        <button type="submit">Add to Cart </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection