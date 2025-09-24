<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 
    public function create(){
        $cart = session('cart', []);
        $total = 0;
        foreach($cart as $item)
        $total += $item['price']*$item['quantity'];
        return view('checkout.index', compact('cart', 'total'));
    }
    public function store(Request $request){
        $request->validate([
            'address'=>'required|string',
            'payment_method'=>'required|in:cod,online',
        ]);
        $cart = session('cart',[]);
        $total = 0;
        foreach($cart as $item){
            $total+=$item['price']*$item['quantity'];
        }
       $order = Order::create([
            'shipping_address'=>$request->address,
            'total'=>$total,
            'status'=>'pending',
            'payment_method'=>$request->payment_method,
        ]);
        session()->forget('cart');
        return redirect()->route('checkout.order-success', $order->id)->with('success', 'Successfully Order Place');
    }  
    public function success($id){
        $order = Order::findOrFail($id);
        return view('checkout.order-success', compact('order'));
    }

}
