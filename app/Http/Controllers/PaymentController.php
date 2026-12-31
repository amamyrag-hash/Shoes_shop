<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
   public function pay(Order $order)
{
    abort_if($order->paid_at, 422, 'این سفارش قبلاً پرداخت شده');

    $z = config('services.zarinpal');

    $response = Http::acceptJson()->post("{$z['url']}/v4/payment/request.json", [
        'merchant_id'  => $z['merchant_id'],
        'amount'       => (int) $order->total_amount,
        'currency'     => 'IRT',
        'callback_url' => route('payment.callback'),
        'description'  => "سفارش {$order->id}",
    ]);

    if ($response->json('data.code') !== 100) {
        return response()->json(['message' => 'اتصال به درگاه ناموفق بود'], 502);
    }

    $authority = $response->json('data.authority');

    $order->forceFill(['authority' => $authority])->save();

    return response()->json([
        'url' => "{$z['url']}/StartPay/{$authority}",
    ]);
}

    public function callback(Request $request)
    {
        $request->validate([
            'Authority' => 'required|string',
            'Status'    => 'required|string',
        ]);

        $z = config('services.zarinpal');
        $order = Order::where('authority', $request->query('Authority'))->firstOrFail();
        $failed = "{$z['frontend']}/payment/failed";

        if ($request->query('Status') !== 'OK') {
            return redirect($failed);
        }

        $response = Http::acceptJson()->post("{$z['url']}/v4/payment/verify.json", [
            'merchant_id' => $z['merchant_id'],
            'amount'      => (int) $order->total_price,
            'authority'   => $order->authority,
        ]);

        if (! in_array($response->json('data.code'), [100, 101], true)) {
            return redirect($failed);
        }

        $order->forceFill([
            'ref_id'  => $response->json('data.ref_id') ?? $order->ref_id,
            'paid_at' => $order->paid_at ?? now(),
        ])->save();

        return redirect("{$z['frontend']}/payment/success?ref_id={$order->ref_id}");
    }
}