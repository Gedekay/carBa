<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Liste chauffeurs en attente
    public function pendingDrivers()
    {
        return User::where('role', 'chauffeur')
            ->where('status', 'pending')
            ->get();
    }

    // Approuver
    public function approve($id)
    {
        $user = User::findOrFail($id);

        $user->update(['status' => 'approved']);

        return response()->json(['message' => 'Chauffeur approuvé']);
    }

    // Rejeter
    public function reject($id)
    {
        $user = User::findOrFail($id);

        $user->update(['status' => 'rejected']);

        return response()->json(['message' => 'Chauffeur rejeté']);
    }
}