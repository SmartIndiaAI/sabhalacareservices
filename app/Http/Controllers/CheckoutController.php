<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart');
        if(!$cart || count($cart) == 0) {
            return redirect()->route('shop.index');
        }
        return view('checkout.index', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'payment_method' => 'required|in:razorpay,cod',
            'delivery_lat' => 'required|numeric',
            'delivery_lng' => 'required|numeric',
        ]);

        $cart = session('cart');
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if ($request->input('payment_method') === 'cod') {
            $order = Order::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'user_info' => json_encode($request->all()),
                'items' => json_encode($cart),
                'total' => $total,
                'payment_status' => 'cod',
                'payment_method' => 'cod',
                'delivery_lat' => $request->input('delivery_lat'),
                'delivery_lng' => $request->input('delivery_lng'),
                'razorpay_order_id' => null,
            ]);

            session()->forget('cart');
            return redirect()
                ->route('checkout.success')
                ->with('checkout_method', 'cod')
                ->with('success_message', 'Order placed successfully! You can pay with cash on delivery.');
        }

        $apiKey = env('RAZORPAY_KEY', 'rzp_test_YourKeyHere');
        $apiSecret = env('RAZORPAY_SECRET', 'YourSecretHere');
        
        try {
            $api = new Api($apiKey, $apiSecret);
            $orderData = [
                'receipt'         => 'rcptid_' . time(),
                'amount'          => $total * 100, // Amount in paise
                'currency'        => 'INR'
            ];
            
            $razorpayOrder = $api->order->create($orderData);
            $razorpayOrderId = $razorpayOrder['id'];
        } catch (\Exception $e) {
            // Log error in production
            $razorpayOrderId = 'order_dummy_' . uniqid();
        }

        $order = Order::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'user_info' => json_encode($request->all()),
            'items' => json_encode($cart),
            'total' => $total,
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'delivery_lat' => $request->input('delivery_lat'),
            'delivery_lng' => $request->input('delivery_lng'),
            'razorpay_order_id' => $razorpayOrderId,
        ]);

        return view('checkout.pay', [
            'order' => $order,
            'razorpayOrderId' => $razorpayOrderId,
            'amount' => $total * 100,
            'apiKey' => $apiKey,
            'userInfo' => $request->all()
        ]);
    }

    public function resume(Order $order)
    {
        if ($order->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }
        
        if ($order->payment_status !== 'pending') {
            return redirect()->route('dashboard')->with('error', 'Order is already processed.');
        }

        $apiKey = env('RAZORPAY_KEY', 'rzp_test_YourKeyHere');
        
        return view('checkout.pay', [
            'order' => $order,
            'razorpayOrderId' => $order->razorpay_order_id,
            'amount' => $order->total * 100,
            'apiKey' => $apiKey,
            'userInfo' => json_decode($order->user_info, true)
        ]);
    }

    public function callback(Request $request)
    {
        $input = $request->all();
        $apiKey = env('RAZORPAY_KEY', 'rzp_test_YourKeyHere');
        $apiSecret = env('RAZORPAY_SECRET', 'YourSecretHere');

        if (!empty($input['razorpay_payment_id'])) {
            try {
                $api = new Api($apiKey, $apiSecret);
                $attributes = [
                    'razorpay_order_id' => $input['razorpay_order_id'],
                    'razorpay_payment_id' => $input['razorpay_payment_id'],
                    'razorpay_signature' => $input['razorpay_signature']
                ];
                $api->utility->verifyPaymentSignature($attributes);

                $order = Order::where('razorpay_order_id', $input['razorpay_order_id'])->first();
                if ($order) {
                    $order->update([
                        'payment_status' => 'success',
                        'payment_method' => 'razorpay',
                    ]);
                }

                session()->forget('cart');
                return redirect()->route('checkout.success');

            } catch (\Exception $e) {
                return redirect()->route('shop.index')->with('error', 'Payment failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('shop.index')->with('error', 'Payment failed or cancelled.');
    }

    public function fail(Request $request, Order $order)
    {
        if ($order->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            return response()->json(['success' => false], 403);
        }

        if ($order->payment_status === 'pending') {
            $order->update([
                'payment_status' => 'failed',
                'payment_method' => 'razorpay',
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function success()
    {
        return view('checkout.success');
    }
}
