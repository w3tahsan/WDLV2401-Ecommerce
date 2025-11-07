<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    function coupon()
    {
        $coupons = Coupon::all();
        return view('backend.coupon.coupon', [
            'coupons'=> $coupons,
        ]);
    }
    function coupon_store(Request $request)
    {
        Coupon::insert([
            'coupon' => $request->coupon,
            'amount' => $request->amount,
            'type' => $request->type,
            'validity' => $request->validity,
        ]);

        return back();
    }
}
