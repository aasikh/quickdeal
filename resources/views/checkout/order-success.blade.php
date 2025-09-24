<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Order Success</title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4 text-center">
      <h2 class="text-success mb-3">🎉 Thank You!</h2>

      <p>Your Order ID: <strong>{{ $order->id }}</strong></p>
      <p>Total Amount: ₹{{ $order->total }}</p>
      <p>Payment Method: {{ strtoupper($order->payment_method) }}</p>

      {{-- NEW: show payment status --}}
      <p>
        Payment Status:
        <span class="badge 
            {{ $order->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }}">
          {{ ucfirst($order->status) }}
        </span>
      </p>

      <p>Shipping Address: {{ $order->shipping_address }}</p>

      <a href="{{ route('home') }}" class="btn btn-primary mt-3">Back to Home</a>
    </div>
  </div>
</body>
</html>
