<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    //
    public function index(){
        $orders = Order::with('items.product')->get();
        return view('orders.index', compact('orders'));
    }
    public function store(Request $request)
{
    // Assume ek order already create hua
    $order = Order::create([
        'user_id' => auth()->id(),
        'shipping_address' => $request->address,
        'total' => $request->total,
        'status' => 'pending',
    ]);

    // Ab cart items order_items me daalo
    foreach (session('cart') as $productId => $item) {
        OrderItem::create([
            'order_id'   => $order->id,   // iss order ka ID
            'product_id' => $productId,   // product ka ID
            'quantity'   => $item['quantity'],
            'price'      => $item['price'],
        ]);
    }

    // Cart clear
    session()->forget('cart');

    return redirect()->route('orders.index');
}

}

