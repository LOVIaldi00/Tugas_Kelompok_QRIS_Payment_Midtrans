<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function createQris(Request $request)
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            "payment_type" => "qris",
            "transaction_details" => [
                "order_id" => "ORDER-" . time(),
                "gross_amount" => $request->amount ?? 15000
            ]
        ];

        $charge = \Midtrans\CoreApi::charge($params);

        return response()->json($charge);
    }

    public function view()
    {
        return view('pay');
    }
}
