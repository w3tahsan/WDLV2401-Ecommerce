<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderConroller extends Controller
{
    function orders()
    {
        $orders = Order::latest()->get();
        return view('backend.order.order', [
            'orders' => $orders,
        ]);
    }
    function order_status(Request $request, $id)
    {
        Order::find($id)->update([
            'status' => $request->status,
        ]);
        return back();
    }

    function downlaod_invoice($order_id){
        $pdf = Pdf::loadView('order_mail', [
            'order_id'=> $order_id
        ]);
        return $pdf->download('invoice.pdf');
    }
}
