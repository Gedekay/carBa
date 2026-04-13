<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Ride;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function pay(Request $request, $rideId)
    {
        $request->validate([
            'phone' => 'required',
            'method' => 'required|in:mpesa,airtel'
        ]);

        $ride = Ride::findOrFail($rideId);

        if ($ride->payment_method !== 'mobile_money') {
            return response()->json([
                'message' => 'Cette course ne nécessite pas Mobile Money'
            ], 400);
        }

        $payment = Payment::create([
            'ride_id' => $ride->id,
            'phone' => $request->phone,
            'amount' => $ride->price,
            'method' => $request->method,
            'status' => 'pending'
        ]);

        // 🚀 Appel API Mobile Money
        $response = $this->sendPaymentRequest($payment);

        return response()->json([
            'message' => 'Demande envoyée',
            'payment' => $payment,
            'api_response' => $response
        ]);
    }

    private function sendPaymentRequest($payment)
    {
        // ⚠️ SIMULATION (à remplacer par API réelle)
        return [
            'status' => 'success',
            'transaction_id' => 'TX-' . rand(10000, 99999)
        ];
    }

    // 🔔 callback opérateur
    public function callback(Request $request)
    {
        $transactionId = $request->transaction_id;

        $payment = Payment::where('transaction_id', $transactionId)->first();

        if (!$payment) {
            return response()->json(['message' => 'Introuvable'], 404);
        }

        $payment->update([
            'status' => 'success'
        ]);

        return response()->json(['message' => 'Paiement confirmé']);
    }
}