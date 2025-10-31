<?php


namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Enregistrement d'un nouvel utilisateur (Inscription).
     */
    public function register(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'phone_number' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users',
            'xbet_id' => 'required|string|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Création de l'utilisateur
        $user = User::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'xbet_id' => $request->xbet_id,
            'password' => Hash::make($request->password),
            'role' => 'user', // Rôle par défaut
        ]);

        // 3. Création du jeton d'accès
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inscription réussie.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);
    }

    /**
     * Connexion de l'utilisateur.
     */
    public function login(Request $request)
    {
        // On se connecte avec le xbet_id et le mot de passe
        $request->validate([
            'xbet_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('xbet_id', $request->xbet_id)->first();

        // Vérification de l'existence de l'utilisateur et du mot de passe
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'xbet_id' => ['Les informations d\'identification fournies sont incorrectes.'],
            ]);
        }

        // Suppression des jetons existants (pour une session unique)
        $user->tokens()->delete();

        // Création d'un nouveau jeton d'accès
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    /**
     * Déconnexion (révocation du jeton).
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.'
        ]);
    }
}