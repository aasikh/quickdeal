<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2> Your Shoping Cart </h2>

    @if(session('success'))
       <p style="color:green;"> {{session('success')}} </p>
        @endif
      @php $cart = session('cart', []); @endphp

@if(empty($cart))
    <p>Your Cart is Empty</p>
@else
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $id => $item)
                @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>
                        @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" width="50">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>{{ $item['price'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $subtotal }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" align="right"><strong>Total:</strong></td>
                <td><strong>{{ $total }}</strong></td>
            </tr>
        </tbody>
    </table>
@endif

</body>
</html>