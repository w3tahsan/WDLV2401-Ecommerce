<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    function add_cart(Request $request)
    {

        $request->validate([
            'color_id' => 'required',
            'size_id' => 'required',
        ], [
            'color_id.required' => 'please select color',
            'size_id.required' => 'please select size',
        ]);

        Cart::insert([
            'customer_id' => $request->customer_id,
            'product_id' => $request->product_id,
            'color_id' => $request->color_id,
            'size_id' => $request->size_id,
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'success' => 'Product added to Carts',
        ]);
    }

    function cart($id)
    {
        $carts = Cart::with('rel_to_product')->where('customer_id', $id)->get();
        $carts->each(function ($cart) {
            $cart->inventory = $cart->inventory;
        });
        return response()->json([
            'carts' => $carts,
        ]);
    }

    function cart_update(Request $request)
    {
        $carts = $request->input('carts');

        foreach ($carts as $cart) {
            Cart::where('id', $cart['id'])->update([
                'quantity' => $cart['quantity']
            ]);
        }

        return response()->json([
            'success' => 'Cart Updated',
        ]);
    }
}
