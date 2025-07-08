<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeCommentController extends Controller
{
    // Ajouter un like
    public function storeLike(Request $request, Article $article)
    {     $user = $request->user();
            // Vérifier si l'utilisateur a déjà liké l'article
            if (Like::where('article_id', $article->id)->where('user_id',$user->id)->exists()) {
                return response()->json(['message' => 'Vous avez déjà liké cet article.'], 400);
            }
    
            // Ajouter un like
            $like = new Like();
            $like->article_id = $article->id;
            $like->user_id = $user->id;
            $like->save();
    
            // Return the updated like count for the article
            $likesCount = $article->likes()->count();
    
            return response()->json([
                'message' => 'Article liké !',
                'likes_count' => $likesCount
            ], 201);
        
    }
       // Supprimer un like
       public function destroyLike(Request $request, Article $article)
       {
           $user = $request->user();
       
           // Vérifier si l'utilisateur a liké l'article
           $like = Like::where('article_id', $article->id)
                       ->where('user_id', $user->id)
                       ->first();
       
           if (!$like) {
               return response()->json(['message' => 'Vous n\'avez pas liké cet article.'], 404);
           }
       
           // Supprimer le like
           $like->delete();
       
           // Return the updated like count for the article
           $likesCount = $article->likes()->count();
       
           return response()->json([
               'message' => 'Like supprimé !',
               'likes_count' => $likesCount
           ]);
       }
       public function userLikes(Request $request)
       {
        $user = $request->user(); // Récupérer l'utilisateur connecté
    
            if (!$user) {
                return response()->json(['message' => 'Utilisateur non authentifié'], 401);
            }
    
            $likes = Like::where('user_id', $user->id)
                ->with('article') // Charger les articles liés aux likes
                ->orderBy('created_at', 'desc')
                ->get();
    
            return response()->json($likes);
      }
       public function storeComment(Request $request, Article $article)
       {
           $request->validate([
               'comment' => 'required|string'
           ]);
   
           // Création du commentaire
           $comment = new Comment();
           $comment->comment = $request->comment;
           $comment->article_id = $article->id;
           $comment->user_id = Auth::id(); // Associer le commentaire à l'utilisateur authentifié
           $comment->save();
   
           return response()->json($comment, 201);
       }
         // Fonction pour mettre à jour un commentaire
    public function updateComment(Request $request, Comment $comment)
    {
        // Vérifier si l'utilisateur est le propriétaire du commentaire
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['error' => 'Vous ne pouvez pas modifier ce commentaire'], 403);
        }

        // Validation des données
        $request->validate([
            'comment' => 'required|string'
        ]);

        // Mise à jour du commentaire
        $comment->comment = $request->comment;
        $comment->save();

        return response()->json($comment);
    }

    // Fonction pour supprimer un commentaire
    public function destroyComment(Comment $comment)
    {
        // Vérifier si l'utilisateur est le propriétaire du commentaire
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['error' => 'Vous ne pouvez pas supprimer ce commentaire'], 403);
        }

        // Suppression du commentaire
        $comment->delete();

        return response()->json(['message' => 'Commentaire supprimé avec succès']);
    }
    public function getComments($id,Request $request)
    {
        // Trouver l'article par son ID
        $article = Article::find($id);
        // Si l'article n'existe pas, renvoyer une erreur
        if (!$article) {
            return response()->json(['message' => 'Article non trouvé'], 404);
        }
        $comments = Comment::where('article_id', $id)
        ->with(['user']) // Charge la relation user avec le commentaire
        ->orderBy('created_at', 'desc')->get();

    // Retourner les commentaires avec les données de l'utilisateur
    return response()->json($comments);
    }

    public function userComments(Request $request)
   {
    $user = $request->user(); // Récupérer l'utilisateur connecté

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non authentifié'], 401);
        }

        $comments = Comment::where('user_id', $user->id)
            ->with('article') // Charger les articles liés aux commentaires
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
  }

}
