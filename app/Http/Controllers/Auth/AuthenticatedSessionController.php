<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        // Vérifier si l'email existe
        $user = \App\Models\User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json([
                'message' => 'L\'email est incorrect',
            ], 422);
        }
    
        // Vérifier si le mot de passe est correct
        if (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Le mot de passe est incorrect.',
            ], 422);
        }
    
        //stop li mamverifyich
        // if (is_null($user->email_verified_at)) {
        //     return response()->json(['message' => 'Veuillez vérifier votre adresse email.'], 403);
        // }
        // Si l'email et le mot de passe sont corrects authentifier l'utilisateur
        Auth::login($user);
    
        // Regénérer la session
        $request->session()->regenerate();
    
        // Générer un token pour l'utilisateur
        $token = $user->createToken('authToken')->plainTextToken;
    
        // Retourner les détails de l'utilisateur avec le token
        return response()->json([
            'user' => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'datenaissance' => $user->datenaissance,
                'email' => $user->email,
                'role' => $user->role,
                'profile_photo_path' => $user->profile_photo_path,
            ],
            'token' => $token,
        ]);
    }
    
    // public function store(LoginRequest $request)
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();
    //     return response()->noContent();
    //      // Récupérer l'utilisateur authentifié
    //     //  $user = Auth::user();

    //     //  // Générer un token
    //     // $token = $user->createToken('authToken')->plainTextToken;
 
    //     //  return response()->json([
    //     //      'user' => [
    //     //          'id' => $user->id,
    //     //          'name' => $user->name,
    //     //          'email' => $user->email,
    //     //          'role' => $user->role 
    //     //      ],
    //     //      'token' => $token
    //     //  ]);
    // }
    
    

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): Response
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
