<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // INSCRIPTION
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        try {
            $token = JWTAuth::fromUser($user);
        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Impossible de créer le jeton',
            ], 500);
        }

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ], 201);
    }

    // CONNEXION
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'error' => 'Identifiants invalides',
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Impossible de créer le jeton',
            ], 500);
        }

        return response()->json([
            'token'      => $token,
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
        ]);
    }

    // DÉCONNEXION
    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Échec de la déconnexion, veuillez réessayer',
            ], 500);
        }

        return response()->json([
            'message' => 'Déconnexion réussie',
        ]);
    }

    // RÉCUPÉRER LE PROFIL UTILISATEUR
    public function getUser()
    {
        try {
            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'error' => 'Utilisateur introuvable',
                ], 404);
            }

            return response()->json($user);
        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Échec de la récupération du profil utilisateur',
            ], 500);
        }
    }

    // MODIFIER LE PROFIL UTILISATEUR
    public function updateUser(Request $request)
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'error' => 'Utilisateur introuvable',
                ], 404);
            }

            $validated = $request->validate([
                'name'  => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            ]);

            $user->update($validated);

            return response()->json($user);
        } catch (JWTException $e) {
            return response()->json([
                'error' => "Échec de la mise à jour de l'utilisateur",
            ], 500);
        }
    }
}