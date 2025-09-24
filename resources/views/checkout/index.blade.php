<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="card p-4 shadow-sm">
        <h2 class="text-center mb-4">Checkout Page</h2>

        <p><strong>Cart Items:</strong> {{ count($cart) }}</p>
        <p><strong>Grand Total:</strong> ₹{{ $total }}</p>

        <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="address" class="form-label">Shipping Address</label>
                <input type="text" class="form-control" name="address" id="address" placeholder="Enter your shipping address" required>
            </div>


            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                    <label class="form-check-label" for="cod">Cash on Delivery</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="online" value="online">
                    <label class="form-check-label" for="online">Online Payment</label>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Place Order</button>
        </form>

        <div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-link">← Back to Home</a>
        </div>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('checkout-form').addEventListener('submit', function(e){
        var paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
     if(payment_method==='online'){
        e.preventDefault();

        var option = {
            "key" : "{{config('services.razorpay.key') }}",
            "amount": {{ $total * 100}},
            "currency":"INR",
            "name":"QuickDeal",
            "description":"Order Payment",
            "handler": function (response){
                // send info to backend verification 
                axios.post( "{{ route('payment.callback') }}", {
                    order_id: "{{ $order->id ?? 0}}",
                    payment_id: response.razorpay_payment_id,
                    signature : response.razorpay_signature
                }).then(res=> {
                    window.location.href="/order-success"+ res.data.order_id;
                });
            },
           "prefill": {
           "name": "{{ auth()->check() ? auth()->user()->name : '' }}",
           "email": "{{ auth()->check() ? auth()->user()->email : '' }}"
          },
            "theme": {
                "color": "#28a745"
            }
        };
         var rzp1 = new Razorpay(options);
        rzp1.open();
        
     }
    });
</script>
</body>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</html>
