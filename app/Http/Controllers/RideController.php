<?php

namespace App\Http\Controllers;

use App\Models\DriverLocation;
use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RideController extends Controller
{
    public function createRide(Request $request)
    {
        $request->validate([
            'pickup_lat' => 'required|numeric|between:-90,90',
            'pickup_lng' => 'required|numeric|between:-180,180',
            'destination_lat' => 'required|numeric|between:-90,90',
            'destination_lng' => 'required|numeric|between:-180,180',
            'vehicle_type' => 'required|in:confort,commercial',
            'payment_method' => 'required|in:cash,mobile_money',
        ]);

        $distance = $this->calculateDistance(
            $request->pickup_lat,
            $request->pickup_lng,
            $request->destination_lat,
            $request->destination_lng
        );

        // 💰 prix amélioré
        $baseFare = 1000;
        $pricePerKm = 500;
        $price = $baseFare + ($distance * $pricePerKm);

        $driver = $this->findNearestDriver(
            $request->pickup_lat,
            $request->pickup_lng
        );

        $ride = Ride::create([
            'client_id' => auth()->id(),
            'driver_id' => null,
            'vehicle_type' => $request->vehicle_type,
            'pickup_lat' => $request->pickup_lat,
            'pickup_lng' => $request->pickup_lng,
            'destination_lat' => $request->destination_lat,
            'destination_lng' => $request->destination_lng,
            'price' => $price,
            'payment_method' => $request->payment_method,
            'status' => 'pending'
        ]);

        return response()->json([
            'ride' => $ride,
            'nearest_driver' => $driver
        ]);
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    private function findNearestDriver($lat, $lng)
    {
        $radius = 5;

        return DriverLocation::select(
            'driver_locations.*',
            DB::raw("
                (6371 * acos(
                    cos(radians($lat)) 
                    * cos(radians(lat)) 
                    * cos(radians(lng) - radians($lng)) 
                    + sin(radians($lat)) 
                    * sin(radians(lat))
                )) AS distance
            ")
        )
        ->whereHas('driver', function ($q) {
            $q->where('role', 'chauffeur')
            ->where('status', 'approved')
            ->where('is_available', true)
            ->where('is_online', true); // ✅ AJOUT ICI
        })
        ->having('distance', '<', $radius)
        ->orderBy('distance')
        ->first();
    }
}
