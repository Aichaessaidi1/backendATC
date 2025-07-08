<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Follow;
use App\Models\Notification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Afficher une liste des articles avec l'URL complète de l'image.
     */
      public function indexAdmin(){

        // Récupérer tous les articles avec les informations de l'utilisateur (journaliste)
         $articles = Article::with('user')->get()->map(function ($article) {
            $article->user_name = $article->user ? $article->user->getNomCompletAttribute() : null;

            return $article;
        });
         return response()->json($articles);

         }

    // public function indexAdmin(){
    //     $articles = Article::all();
    //     return response()->json($articles);
    // }

    public function index() {
        $articles = Article::where('status', 'approuvé')->with('user')->get()->map(function ($article) {
            // Ajouter l'URL complète de l'image
            $article->image = $article->image ? asset('storage/' . $article->image) : null;
            // Ajouter l'URL complète de la vidéo
            $article->video = $article->video ? asset('storage/' . $article->video) : null;
            // Ajouter le nom complet de l'utilisateur
            $article->user_name = $article->user ? $article->user->getNomCompletAttribute() : null;

            return $article;
        });

        return response()->json($articles);
    }

    public function indexcategories(Request $request)
    {
        $categoryType = $request->query('category');

        // Vérifier si une catégorie correspond au type fourni
        $category = Category::where('type', $categoryType)->first();

        if (!$category) {
            return response()->json(['message' => 'Catégorie introuvable'], 404);
        }

        // Récupérer les articles approuvés liés à cette catégorie
        $articles = Article::where('category_id', $category->id)
            ->where('status', 'approuvé')
            ->with('user')
            ->get()
            ->map(function ($article) {
                return [
                    'id' => $article->id,
                    'titre' => $article->titre,
                    'description' => $article->description,
                    'image' => $article->image ? asset('storage/' . $article->image) : null,
                    'video' => $article->video ? asset('storage/' . $article->video) : null,
                    'datearticle' => $article->datearticle,
                    'mapurl' => $article->mapurl,
                    'user_name' => $article->user ? $article->user->getNomCompletAttribute() : null,
                ];
            });

        return response()->json($articles);
    }

    public function indexjournalist()
    {
        $userId = Auth::id();

        $articles = Article::where('user_id', $userId)
            ->with('user')
            ->get()
            ->map(function ($article) {
                $article->image = $article->image ? asset('storage/' . $article->image) : null;
                $article->video = $article->video ? asset('storage/' . $article->video) : null;
                $article->user_name = $article->user ? $article->user->getNomCompletAttribute() : null;

                return $article;
            });

        return response()->json($articles);
    }

    public function show($id)
    {
        // Charger l'article avec l'utilisateur et la catégorie
        $article = Article::with(['user', 'category'])->find($id);
    
        if (!$article) {
            return response()->json(['message' => 'Article non trouvé'], 404);
        }
    
        return response()->json([
            'id' => $article->id,
            'titre' => $article->titre,
            'description' => $article->description,
            'image' => $article->image ? asset('storage/' . $article->image) : null,
            'video' => $article->video ? asset('storage/' . $article->video) : null,
            'created_at' => $article->created_at,
            'user_name' => $article->user ? $article->user->getNomCompletAttribute() : null,
            'category' => $article->category ? $article->category->type : null, // Ajout de la catégorie
            'mapurl' => $article->mapurl,
        ]);
    }
    

    /**
     * Enregistrer un nouvel article.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video' => 'nullable|file|mimes:mp4,mov,avi,mkv|max:50000',
            'datearticle' => 'required|date',
            'mapurl' => 'string'
        ]);

        $imagePath = $request->file('image') ? $request->file('image')->store('articles', 'public') : null;
        $videoPath = $request->file('video') ? $request->file('video')->store('articles/videos', 'public') : null;

        $article = Article::create([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'mapurl' => $validated['mapurl'],
            'image' => $imagePath,
            'video' => $videoPath,
            'datearticle' => $validated['datearticle'],
            'user_id' => Auth::id(),
            'status' => 'en_attente',
        ]);

        $article->image = $article->image ? asset('storage/' . $article->image) : null;
        $article->video = $article->video ? asset('storage/' . $article->video) : null;
        $article->user_name = $article->user->getNomCompletAttribute();

        
    // **Envoyer une notification aux abonnés**
    $followers = Follow::where('journalist_id', Auth::id())->pluck('user_id');

    foreach ($followers as $follower) {
        Notification::create([
            'user_id' => $follower,
            'article_id' => $article->id,
            'message' => "Un nouvel article a été publié par " . Auth::user()->prenom . ' ' . Auth::user()->nom,
        ]);
    }
        return response()->json($article);
    }

    /**
     * Mettre à jour un article existant.
     */
    public function update(Request $request)
    { 
        $article =Article::find($request->id);

        // // Vérifier que l'utilisateur est le propriétaire de l'article
        // if ($article->user_id !== Auth::id()) {
        //     return response()->json(['message' => 'Non autorisé'], 403);
        // }
       
        $article = Article::find($request->id);

            if (!$article) {
                return response()->json(['message' => 'Article non trouvé'], 404);
            }

        $validated = $request->validate([
            'titre' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video' => 'nullable|file|mimes:mp4,mov,avi,mkv|max:50000', // Validate video
            'datearticle' => 'required|date',
            'mapurl'=>'string'
        ]);

        $article->titre=$request->titre;
        $article->description=$request->description;
        $article->datearticle=$request->datearticle;
         $article->mapurl=$request->mapurl;
        $article->category_id = $validated['category_id']; // Assurez-vous que la catégorie est bien mise à jour

        // Gestion de la photo de profil
        if ($request->file('image')) {
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
                    }
            $imagePath = $request->file('image')->store('articles', 'public');
            $article->image = $imagePath;
            }
 
    
        // // Si une nouvelle image est fournie, supprimer l'ancienne avant d'enregistrer la nouvelle
        // if ($request->hasFile('image')) {
        //     if ($article->image) {
        //         Storage::disk('public')->delete($article->image);
        //     }
        //     $validated['image'] = $request->file('image')->store('articles', 'public');
        // }
    
        // Si une nouvelle vidéo est fournie, supprimer l'ancienne avant d'enregistrer la nouvelle
        if ($request->hasFile('video')) {
            if ($article->video && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->video);
                    }
            $videoPath = $request->file('video')->store('articles/videos', 'public');
            $article->video = $videoPath;
        }
    
        $article->update();
    
        // Ajouter l'URL complète de l'video et de la vidéo avant de renvoyer la réponse
        $article->image = $article->image ? asset('storage/' . $article->image) : null;
        $article->video = $article->video ? asset('storage/' . $article->video) : null; // Video URL
    
        return response()->json([
            'message' => 'Article mis à jour avec succès',
            'article' => $article
        ]);
    }
    /**
     * Supprimer un article et son image associée.
     */
    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        if ($article->video) {
            Storage::disk('public')->delete($article->video);
        }

        $article->delete();

        return response()->json(['message' => 'Article supprimé avec succès']);
    }

    // Approuver un article
    public function approuverArticle($id)
    {
        // Trouver l'article par son ID
        $article = Article::findOrFail($id);

        // Mettre à jour le statut de l'article en "approuvé"
        $article->update(['status' => 'approuve']);

        // Retourner une réponse JSON
        return response()->json(['message' => 'Article approuvé avec succès'], 200);
    }

    // Rejeter un article
    public function rejeterArticle($id)
    {
        // Trouver l'article par son ID
        $article = Article::findOrFail($id);

        // Mettre à jour le statut de l'article en "rejeté"
        $article->update(['status' => 'rejete']);

        // Retourner une réponse JSON
        return response()->json(['message' => 'Article rejeté avec succès'], 200);
    }
    public function generatePdf($id)
    {
        // Récupérer l'article depuis la base de données
        $article = Article::find($id);
        
        // Vérifier si l'article existe
        if (!$article) {
            return response()->json(['message' => 'Article non trouvé'], 404);
        }
    
        // Charger la vue Blade et la convertir en PDF
        $pdf = PDF::loadView('pdf.article', ['article' => $article]);
    
        // Télécharger le PDF généré
        return $pdf->download('article_' . $article->id . '.pdf');
    }
    public function generateXml($id)
{
    // Récupérer l'article depuis la base de données
    $article = Article::find($id);

    // Vérifier si l'article existe
    if (!$article) {
        return response()->json(['message' => 'Article non trouvé'], 404);
    }

    // Créer le contenu XML
    $xml = new \SimpleXMLElement('<article/>');
    $xml->addChild('id', $article->id);
    $xml->addChild('titre', $article->titre);
    $xml->addChild('description', $article->description);
    $xml->addChild('created_at', $article->created_at);

    // Générer le contenu XML en string
    $xmlContent = $xml->asXML();

    // Retourner le XML comme fichier téléchargeable
    return Response::make($xmlContent, 200, [
        'Content-Type' => 'application/xml',
        'Content-Disposition' => 'attachment; filename="article_' . $article->id . '.xml"',
    ]);
}
    
}


