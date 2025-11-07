<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    function my_order($id){
        $myorders = Order::where('customer_id', $id)->get();

        return response()->json([
            'myorder'=>$myorders
        ]);
    }
    function downlaod_invoice($order_id)
    {
        $pdf = Pdf::loadView('order_mail', [
            'order_id' => $order_id
        ]);
        return $pdf->download('invoice.pdf');
    }
}
