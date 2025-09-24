<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
   public function index(){
    $cart = session('cart', []);
    $total = 0;
    foreach($cart as $id =>$item)
      $total += $item['quantity']*$item['price'];
    return view('cart.index', compact('cart', 'total'));
   }
  
   public function add(Request $request, $id){
    $product = Product::findOrFail($id);
    $cart = session('cart', []);
    if(array_key_exists($id, $cart)){
        $cart[$id]['quantity'] +=(int) $request->input('quantity', 1); 
    }else{
      $cart[$id] = [
        'name'=>$product->name,
        'price'=>$product->price,
        'quantity'=>(int) $request->input('quantity', 1),
      ];
    } 
    session(['cart'=>$cart]);
    return redirect()->route('cart.index')->with('success', 'successfully add product');
   }
   public function remove(Request $request , $id){
   $cart = session('cart',[]);
   if(isset($cart[$id])){
    unset($cart[$id]);
   }
   session()->put('cart', $cart);
 return redirect()->route('cart.index')->with('success', 'successfully remove item form your cart');   
}
public function update(Request $request , $id){
    $request->validate([
        'quantity'=>'required|integer|min:1'
    ]);
    $cart = session('cart', []);
    if(isset($cart[$id])){
        $cart[$id]['quantity'] = $request->quantity;
        session()->put('cart', $cart);
    }
    return redirect()->route('cart.index')->with('success', 'successfully item update');
}
}
