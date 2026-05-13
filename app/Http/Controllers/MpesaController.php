<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Order;

class MpesaController extends Controller
{
    // 🔑 Generate Access Token
    public function getAccessToken()
    {
        $response = Http::withBasicAuth(
            env('MPESA_CONSUMER_KEY'),
            env('MPESA_CONSUMER_SECRET')
        )->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

        if ($response->successful()) {
            return $response['access_token'];
        }

        \Log::error('Failed to get M-Pesa access token', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return null;
    }


    // 💳 Initiate STK Push
    public function stkPush(Request $request)
    {
        $amount = $request->amount;
        $phone = $request->phone;
        $productId = $request->product_id;

        $timestamp = now()->format('YmdHis');
        $password = base64_encode(env('MPESA_SHORTCODE') . env('MPESA_PASSKEY') . $timestamp);

        $response = Http::withToken($this->getAccessToken())
            ->post('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => env('MPESA_SHORTCODE'),
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone,
                'PartyB' => env('MPESA_SHORTCODE'),
                'PhoneNumber' => $phone,
                'CallBackURL' => 'https://f207-102-215-78-48.ngrok-free.app/mpesa/callback',
                'AccountReference' => 'Product-' . $productId,
                'TransactionDesc' => 'Product Purchase',
            ]);

        if ($response['ResponseCode'] == 0) {
            return redirect()->back()->with('success', 'Payment request sent. Please check your phone.');
        } else {
            return redirect()->back()->with('error', 'Payment request failed. Try again.');
        }

    }


    // 🔄 Handle Callback
    public function callback(Request $request)
    {
        \Log::info('M-Pesa Callback:', $request->all());

        $stkCallback = $request->input('Body.stkCallback');
        if (!$stkCallback)
            return;

        $resultCode = $stkCallback['ResultCode'];
        $metadata = collect($stkCallback['CallbackMetadata']['Item']);

        $phone = $metadata->firstWhere('Name', 'PhoneNumber')['Value'] ?? null;
        $receipt = $metadata->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;
        $amount = $metadata->firstWhere('Name', 'Amount')['Value'] ?? null;

        // Normalize phone
        if (substr($phone, 0, 1) === '0') {
            $phone = '254' . substr($phone, 1);
        }

        $order = Order::where('receiver_phone', $phone)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if ($order) {
            if ($resultCode == 0) {
                $order->status = 'Paid';          // ✅ mark as Paid
                $order->mpesa_receipt = $receipt; // ✅ save receipt number
            } else {
                $order->status = 'Failed';
            }
            $order->save();
        }
        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Success'
        ]);

    }



}