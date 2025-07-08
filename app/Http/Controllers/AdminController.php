<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Admin;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Retourner tous les utilisateurs (incluant l'admin)
        $users = User::all(); // Récupère tous les utilisateurs de la table 'users'
        return response()->json($users);
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
    
        // Validate the request data (optional but recommended)
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'datenaissance' => 'required|date',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,journalist,admin',  // Adjust roles as needed
            // 'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
         
        // Gestion de la photo de profil
        // if ($request->hasFile('profile_photo_path')) {
        //     Supprimer l'ancienne photo si elle existe
        //     if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
        //         Storage::disk('public')->delete($user->profile_photo_path);
        //     }

        //     Stocker la nouvelle photo
        //     $path = $request->file('profile_photo_path')->store('profile_photos', 'public');
        //     $user->profile_photo_path = $path;
        // }
        // Update user details
        $user->update($validated);
    
        return response()->json($user);
    }
    public function show($userId)
     {
    // Check if the user is authorized to access this resource
    $user = User::findOrFail($userId);  // Retrieve the user by ID or return a 404 if not found

    // Optionally, you can check the current user's role and add more logic for permissions
    // if ($request->user()->role !== 'admin') {
    //     return response()->json(['error' => 'Unauthorized'], 403);
    // }

    return response()->json($user);  // Return the user data in the response
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }else if($user->role == "admin"){
            return response()->json(['error'=>'admin ne peux pas etre supprimer'],404);
        }// Supprimer la photo de profil si elle existe
        else if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        else{
        // Delete the user
        $user->delete();
       }
        return response()->json(['message' => 'User deleted successfully']);
    }
    
    public function searchadmin(Request $request)
    {
        $query = $request->input('query');

        $users = User::where('nom', 'like', "%{$query}%")->get();
        $articles = Article::where('titre', 'like', "%{$query}%")->get();

        return response()->json([
            'users' => $users,
            'articles' => $articles,
        ]);
    }

}
