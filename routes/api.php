<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeCommentController;
use App\Http\Controllers\notificationController;
use App\Models\Follow;
use App\Models\Like;
use App\Http\Controllers\ChatController;

Route::middleware(['auth:sanctum'])->get('/user', 
function (Request $request) {
    return $request->user();
});


Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

 

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    // Route to fetch all users
   Route::get('/users', [AdminController::class, 'index']);

    // Route to update a specific user
    Route::put('/users/{id}', [AdminController::class, 'update']);

    // Route to fetch a specific user (make sure it matches the correct prefix)
    Route::get('/users/{userId}', [AdminController::class, 'show']);

    // Route to delete a specific user
    Route::delete('/users/{id}', [AdminController::class, 'destroy']);
    //  // Récupérer tous les articles pour l'admin
    //  Route::get('api/admin/articles', [ArticleController::class, 'indexAdmin']);

    //  // Approuver un article
    //  Route::post('api/articles/{id}/approuver', [ArticleController::class, 'approve']);
 
    //  // Rejeter un article
    //  Route::post('api/articles/{id}/rejeter', [ArticleController::class, 'reject']);
});

    Route::middleware('auth:sanctum')->group(function () {
    Route::get('admin/articles', [ArticleController::class, 'indexAdmin']);
    Route::patch('/articles/{id}/approuver', [ArticleController::class, 'approuverArticle']);
    Route::patch('/articles/{id}/rejeter', [ArticleController::class, 'rejeterArticle']);
    
});


Route::get('/categories', [CategoryController::class, 'index']);
// Route::get('test',function(){
//     // return response()->json(['mss'=>"hi"]);
//     // $categories = Category::all();

//     // return response()->json(['categories'=>$categories]);
//     return  Category::all();
// });


// Route::post('/articles', [ArticleController::class, 'store']);
// // Route::post('test',function(Request $request ){
// //     return $request;
// // });

// Route::get('/articles', [ArticleController::class, 'index']);
// // Exemple d'une route dans Laravel pour récupérer les articles d'un utilisateur
// Route::get('/api/articles', function (Request $request) {
//     $userId = $request->query('user_id');
//     $articles = Article::where('user_id', $userId)->get();
//     return response()->json($articles);
// });

// Route::get('/articles', [ArticleController::class, 'index']);

// // Créer un article
// Route::post('/articles', [ArticleController::class, 'store']);

// // Mettre à jour un article
// Route::put('/articles/{article}', [ArticleController::class, 'update']);

// // Supprimer un article


// Route::middleware('auth:sanctum')->group(function () {
//     Route::delete('/articles/{article}', [ArticleController::class, 'destroy']);
//     Route::put('/articles/{article}', [ArticleController::class, 'update']);
// });

Route::get('/articles', [ArticleController::class, 'index']);  // GET /articles

Route::get('/articles/categorie', [ArticleController::class, 'indexcategories']);  

Route::get('/articles/{id}', [ArticleController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
 Route::get('/articles/user/journalist', [ArticleController::class, 'indexjournalist']);
    // Créer un nouvel article
    Route::post('/articles/envoyer', [ArticleController::class, 'store']); // POST /articles

    // Mettre à jour un article existant
    Route::post('/articles', [ArticleController::class, 'update']); // PUT /articles/{article}

    // Supprimer un article spécifique
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy']); // DELETE /articles/{article}


});

Route::middleware('auth:sanctum')->post('/update-profile', [RegisteredUserController::class, 'updateprofile']);
// Route pour récupérer les utilisateurs avec le rôle "journalist" (non pour l'admin)
Route::get('/journalists', [RegisteredUserController::class, 'getJournalists']);

//convertir pdf
Route::get('/articles/{id}/pdf', [ArticleController::class, 'generatePdf']);
//convertir xml
Route::get('/articles/{id}/xml', [ArticleController::class, 'generateXml']);

//show profile home
Route::get('/journalists/{id}', [FollowController::class, 'show']);
//follow
Route::middleware('auth:sanctum')->post('/journalists/{id}/follow', [FollowController::class, 'toggleFollow']);
//recuperer status de follow
Route::middleware('auth:sanctum')->get('/journalists/{id}/follow-status', function ( Request $request,$id) {
    $user = $request->user();
    $isFollowing = Follow::where('user_id', $user->id)
        ->where('journalist_id', $id)
        ->exists();
    
    return response()->json(['is_following' => $isFollowing]);
});





Route::get('articles/{article}/like-status', function (Request $request, $id) {
    // Initialiser à false par défaut pour les guests
    $likedByUser = false;
    
    // Vérifier si l'utilisateur est authentifié
    if ($request->user()) {
        $likedByUser = Like::where('user_id', $request->user()->id)
                         ->where('article_id', $id)
                         ->exists();
    }
    
    return response()->json([
        'liked_by_user' => $likedByUser,
        'is_authenticated' => $request->user() ? true : false,
        'likes_count' => Like::where('article_id', $id)->count(),
    ]);
}); //like status




Route::middleware('auth:sanctum')->group(function () {
   
    // Likes routes
    Route::post('articles/{article}/like', [LikeCommentController::class, 'storeLike']);  // Add a like
    Route::delete('articles/{article}/like', [LikeCommentController::class, 'destroyLike']); // Remove a like
    Route::get('/user/likes', [LikeCommentController::class, 'userLikes']);
    
    // Comments routes
    Route::post('articles/{article}/comments', [LikeCommentController::class, 'storeComment']);  // Add a comment
    Route::put('comments/{comment}', [LikeCommentController::class, 'updateComment']);  // Update a comment
    Route::delete('comments/{comment}', [LikeCommentController::class, 'destroyComment']); // Delete a comment

    Route::get('/user/comments', [LikeCommentController::class, 'userComments']);
});    Route::get('/articles/{id}/comments', [LikeCommentController::class, 'getComments']);
//notification
Route::middleware('auth:sanctum')->get('/notifications', [notificationController::class, 'index']);
//admin search
Route::middleware('auth:sanctum')->get('/search', [AdminController::class, 'searchadmin']);


