<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\OrderMail;
use App\Models\Billing;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\StripeOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    function coupon_apply(Request $request)
    {
        $coupon = $request->coupon;

        if (Coupon::where('coupon', $coupon)->exists()) {
            if (Carbon::now()->format('Y-m-d') <= Coupon::where('coupon', $coupon)->first()->validity) {
                return response()->json([
                    'discount' => Coupon::where('coupon', $coupon)->first()->amount,
                    'type' => Coupon::where('coupon', $coupon)->first()->type,
                ]);
            } else {
                return response()->json([
                    'coupon_err' => 'Coupon Expired',
                ]);
            }
        } else {
            return response()->json([
                'coupon_err' => 'Coupon Does not Exist',
            ]);
        }
    }

    function checkout(Request $request)
    {
        $order_id = random_int(10000000, 99999999);

        if($request->payment_method == 'COD'){
            Order::insert([
                'order_id' => $order_id,
                'customer_id' => $request->customer_id,
                'sub_total' => $request->sub_total,
                'total' => $request->total,
                'discount' => $request->discount,
                'coupon' => $request->coupon,
                'payment_method' => $request->payment_method,
                'created_at' => Carbon::now(),
            ]);

            Billing::insert([
                'order_id' => $order_id,
                'customer_id' => $request->customer_id,
                'name' => $request->name,
                'company' => $request->company,
                'street_address' => $request->street_address,
                'apartment' => $request->apartment,
                'city' => $request->city,
                'phone' => $request->phone,
                'email' => $request->email,
                'created_at' => Carbon::now(),
            ]);

            $carts = Cart::with('rel_to_product')->where('customer_id', $request->customer_id)->get();
            $carts->each(function ($cart) {
                $cart->inventory = $cart->inventory;
            });
            foreach ($carts as $cart) {
                OrderProduct::insert([
                    'order_id' => $order_id,
                    'customer_id' => $request->customer_id,
                    'product_id' => $cart->product_id,
                    'color_id' => $cart->color_id,
                    'size_id' => $cart->size_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->inventory->discount_price,
                    'created_at' => Carbon::now(),
                ]);

                Inventory::where('product_id', $cart->product_id)->where('color_id', $cart->color_id)->where('size_id', $cart->size_id)->decrement('quantity', $cart->quantity);
            }

            //Cart::where('customer_id', $request->customer_id)->delete();

            Mail::to($request->email)->send(new OrderMail($order_id));

            return response()->json([
                'success' => 'Order Placed Successfully',
            ]);
        }

        elseif($request->payment_method == 'Stripe'){

            StripeOrder::insert([
                'order_id' => $order_id,
                'customer_id' => $request->customer_id,
                'sub_total' => $request->sub_total,
                'total' => $request->total,
                'discount' => $request->discount,
                'coupon' => $request->coupon,
                'payment_method' => $request->payment_method,
                'name' => $request->name,
                'company' => $request->company,
                'street_address' => $request->street_address,
                'apartment' => $request->apartment,
                'city' => $request->city,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);

            return response()->json([
                'redirect' => url('stripe?order_id='.$order_id)
            ]);
        }
    }
}
