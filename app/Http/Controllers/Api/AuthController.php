<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponses;
use App\Http\Requests\ApiLoginRequest;

class AuthController extends Controller
{

 use ApiResponses; 
 public function login(ApiLoginRequest $request) 
{ 
 // Les données sont déjà validées ici 
 $credentials = $request->validated(); 
  
 return $this->ok('Données de connexion valides', $credentials); } 

public function register(Request $request) 
{
    // Validation des données
    $validated = $request->validate([ 
        'name' => 'required|string|max:255', 
        'email' => 'required|email|unique:users,email', 
        'password' => 'required|string|min:8|confirmed', 
    ]);

    // Création de l'utilisateur
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']), // hash du mot de passe
    ]);

    // Optionnel : générer un token pour authentification API (si tu utilises Sanctum ou Passport)
    $token = $user->createToken('auth_token')->plainTextToken;

    // Réponse JSON
    return response()->json([
        'message' => 'Inscription réussie',
        'user' => $user,
        'token' => $token
    ], 201);
}


}
