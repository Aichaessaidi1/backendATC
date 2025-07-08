<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Follow;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FollowController extends Controller
{
    public function toggleFollow(Request $request, $journalist_id)
    {
        // Récupère l'utilisateur authentifié via l'injection de dépendances
        $user = $request->user();
    
        // Vérifie si l'utilisateur est un "user" 
        if ($user->role === 'user') {
            // Trouve le journaliste par son ID
            $journalist = User::findOrFail($journalist_id); 
    
            // Vérifie si l'utilisateur est bien un journaliste (par rôle)
            if ($journalist->role !== 'journalist') {
                return response()->json(['error' => 'L\'utilisateur suivi n\'est pas un journaliste.'], 400);
            }
    
            // Vérifie si l'utilisateur suit déjà ce journaliste
            $existingFollow = Follow::where('user_id', $user->id)
                                    ->where('journalist_id', $journalist_id)
                                    ->first();
    
            if ($existingFollow) {
                // Si oui, on désabonne l'utilisateur
                $existingFollow->delete();
                return response()->json(['success' => true, 'message' => 'Désabonné avec succès']);
            } else {
                // Si non, on abonne l'utilisateur à ce journaliste spécifique
                Follow::create([
                    'user_id' => $user->id,
                    'journalist_id' => $journalist_id,
                ]);
                return response()->json(['success' => true, 'message' => 'Suivi avec succès']);
            }
        }
    
        return response()->json(['error' => 'Accès non autorisé'], 403);
    }
    public function show(Request $request, $id)
    {
        // Charger le journaliste avec ses articles associés
        $journalist = User::with('articles')->findOrFail($id);
        
        // Vérifier le nombre d'abonnés via la procédure stockée
        $followersCount = DB::select('CALL GetFollowersCount(?)', [$id]);
    
        // Vérifier si l'utilisateur suit déjà ce journaliste
        $user = $request->user();
        $isFollowing = $user ? Follow::where('user_id', $user->id)
                                    ->where('journalist_id', $id)
                                    ->exists() 
                             : false;
    
        // Compter les articles publiés par le journaliste
        $articlesCount = $journalist->articles->count();
    
        // Retourner les données sous format JSON
        return response()->json([
            'id' => $journalist->id,
            'nom' => $journalist->nom,
            'prenom' => $journalist->prenom,
            'bio' => $journalist->bio,
            'profile_photo_path' => $journalist->profile_photo_path,
            'followers_count' => $followersCount[0]->followers_count ?? 0, // Eviter erreur si null
            'articles_count' => $articlesCount,
            'is_following' => $isFollowing,
            'articles' => $journalist->articles,
        ]);
    }   
}