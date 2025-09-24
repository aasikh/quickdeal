<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout Page</title>
</head>
<body>

    <h2>Checkout Page</h2>

    <p>Cart Items: {{ count($cart) }}</p>
    <p>Grand Total: {{ $total }}</p>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div>
            <label for="address">Shipping Address</label>
            <input type="text" name="address" id="address" required />
        </div>
        <button type="submit">Place Order</button>
    </form>

</body>
</html>
