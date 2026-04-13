<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DriverController extends Controller
{
    // 📡 courses disponibles
    public function availableRides()
    {
        return Ride::where('status', 'pending')->get();
    }

    // ✅ accepter course (CORRIGÉ)
    public function acceptRide($id)
    {
        $driver = auth()->user();

        if (!$driver->is_available) {
            return response()->json([
                'message' => 'Vous êtes déjà en course'
            ], 400);
        }

        try {
            DB::transaction(function () use ($id, $driver) {

                $ride = Ride::lockForUpdate()->findOrFail($id);

                if ($ride->status !== 'pending') {
                    throw new \Exception('Course déjà prise');
                }

                $ride->update([
                    'driver_id' => $driver->id,
                    'status' => 'accepted'
                ]);

                $driver->update(['is_available' => false]);
            });

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }

        return response()->json(['message' => 'Course acceptée']);
    }

    // 🚗 démarrer (CORRIGÉ)
    public function startRide($id)
    {
        $ride = Ride::findOrFail($id);

        if ($ride->driver_id !== auth()->id()) {
            return response()->json([
                'message' => 'Non autorisé'
            ], 403);
        }

        $ride->update(['status' => 'on_ride']);

        return response()->json(['message' => 'Course démarrée']);
    }

    // 🏁 terminer
    public function completeRide($id)
    {
        $ride = Ride::findOrFail($id);

        if ($ride->driver_id !== auth()->id()) {
            return response()->json([
                'message' => 'Non autorisé'
            ], 403);
        }

        $ride->update(['status' => 'completed']);

        User::where('id', $ride->driver_id)
            ->update(['is_available' => true]);

        return response()->json(['message' => 'Course terminée']);
    }
}