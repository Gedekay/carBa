<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // LOGIN ADMIN & CHAUFFEUR
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        $user = Auth::user();

        // 🚫 bloquer chauffeur non validé
        if ($user->role === 'chauffeur' && $user->status !== 'approved') {
            Auth::logout();

            return response()->json([
                'message' => 'Compte non validé par admin'
            ], 403);
        }

        // ✅ set online
        $user->is_online = true;
        $user->save();

        return response()->json([
            'user' => $user,
            'token' => $user->createToken('token')->plainTextToken
        ]);
    }

    // INSCRIPTION CHAUFFEUR
    public function registerChauffeur(Request $request)
    {
        $data = $request->validate([
            'nom_complet' => 'required',
            'username' => 'required|unique:users',
            'phone' => 'required|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'nom_complet' => $data['nom_complet'],
            'username' => $data['username'],
            'phone' => $data['phone'],
            'password' => bcrypt($data['password']),
            'role' => 'chauffeur', // 🔒 forcé serveur
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Compte créé, en attente de validation'
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $user = $request->user();

        $user->is_online = false;
        $user->save();

        // 🔥 supprime seulement le token actuel
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté']);
    }
}