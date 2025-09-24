<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="mb-4 text-center">Cart Page</h2>

    @if(count($cart) > 0)
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                    <th>Update</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>₹{{ $item['price'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>
                        <form action="{{ route('cart.remove', $id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('cart.update', $id) }}" method="post" class="d-flex justify-content-center">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm me-2" style="width:80px;">
                            <button class="btn btn-primary btn-sm">Update</button>
                        </form>
                    </td>
                    <td>₹{{ $item['price'] * $item['quantity'] }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="text-end fw-bold">Grand Total:</td>
                    <td class="fw-bold">₹{{ $total }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('products.index')}}" class="btn btn-success">Continue Shopping</a>
        <a href="{{ route('checkout.create')}}" class="btn btn-warning text-white">Checkout Now</a>
    </div>
    @else
    <p class="text-center fs-5">Your Cart is Empty</p>
    @endif
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
