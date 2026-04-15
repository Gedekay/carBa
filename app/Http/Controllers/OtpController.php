<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class OtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ]);

        
        $recentOtp = Otp::where('phone', $request->phone)
            ->where('created_at', '>', now()->subMinute())
            ->first();

        if ($recentOtp) {
            return response()->json([
                'message' => 'Veuillez attendre avant un autre code'
            ], 429);
        }

        $code = random_int(100000, 999999);

        Otp::create([
            'phone' => $request->phone,
            'code' => $code,
            'expires_at' => now()->addMinutes(5)
        ]);

        $this->sendWhatsAppOtp($request->phone, $code);

        return response()->json([
            'message' => 'OTP envoyé avec succès'
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'code' => 'required'
        ]);

        $otp = Otp::where('phone', $request->phone)
            ->where('code', $request->code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json([
                'message' => 'OTP invalide ou expiré'
            ], 400);
        }

        // delete OTP après usage
        $otp->delete();

        
        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            $user = User::create([
                'phone' => $request->phone,
                'role' => 'client',
                'status' => 'approved'
            ]);
        }

        return response()->json([
            'user' => $user,
            'token' => $user->createToken('token')->plainTextToken
        ]);
    }

    private function sendWhatsAppOtp($phone, $code)
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $from = env('TWILIO_WHATSAPP_FROM');

        $url = "https://api.twilio.com/2010-04-01/Accounts/$sid/Messages.json";

        Http::withOptions([
                'verify' => false, 
            ])->asForm()
            ->withBasicAuth($sid, $token)
            ->post($url, [
                'From' => $from,
                'To' => "whatsapp:$phone",
                'Body' => "Votre code OTP est : $code"
            ]);
    }
}