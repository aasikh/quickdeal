<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Razorpay\Api\Api; // Razorpay SDK
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function callback(Request $request)
    {
        $orderId = $request->order_id;
        $paymentId = $request->payment_id;
        $signature = $request->signature;

       $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
       try{
        //varified signature
        $attributes = [
            'razorpay_order_id'=> $orderId,
            'razorpay_payment_id'=>$paymentId,
            'razorpay_signature'=>$signature,
        ];
             $api->utility->verifyPaymentSignature($attributes);
             
      //signature verifies => payment successfully 
      //update payment table 

      $payment = Payment::create([
        'user_id'=>auth::id(),
        'local_receipt'=>$paymentId,
        'amount'=> $request->amount ?? 0 ,
         'currency'=> 'INR',
         'status'=>'paid'
      ]);
      //update order table
      $order = Order::findOrFail($orderId);
      $order->status = 'completed';
      $order->save();
         // Return JSON to JS
            return response()->json(['status'=>'success','order_id'=>$orderId]);

        } catch (\Exception $e) {
            // Verification failed → payment failed
            return response()->json(['status'=>'failed', 'message'=>$e->getMessage()]);
        }
    }
}
