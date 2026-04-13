<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DriverLocation;

class DriverLocationController extends Controller
{
    // chauffeur envoie position
    public function updateLocation(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180'
        ]);

        DriverLocation::updateOrCreate(
            ['driver_id' => auth()->id()],
            [
                'lat' => $request->lat,
                'lng' => $request->lng
            ]
        );

        return response()->json(['message' => 'Position mise à jour']);
    }

    // client voit chauffeur
    public function getDriverLocation($driver_id)
    {
        $location = DriverLocation::where('driver_id', $driver_id)->first();

        if (!$location) {
            return response()->json(['message' => 'Chauffeur non trouvé'], 404);
        }

        return response()->json($location);
    }
}