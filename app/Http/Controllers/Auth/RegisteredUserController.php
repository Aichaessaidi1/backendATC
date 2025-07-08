<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

use Illuminate\Http\JsonResponse;
class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        // Validation des données d'inscription
        $validated = $request->validate([
            'prenom' => ['string', 'max:255'],
            'nom' => ['string', 'max:255'],
            'datenaissance' => ['date'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Rules\Password::defaults()],
            'codeJournaliste' => 'nullable|string',
            'bio'=>['string','nullable'],
            'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);


           // Gérer la photo de profil si elle est fournie
           $photoPath = null;
           if ($request->hasFile('profile_photo_path')) {
               $photoPath = $request->file('profile_photo_path')->store('profile_photos', 'public');
           }
        // Vérification du code journaliste
        if (isset($validated['codeJournaliste']) && $validated['codeJournaliste'] === '2005@17aicha04') {
            // Si le code est valide, créer l'utilisateur avec le code
            $user = User::create([
                'prenom' => $validated['prenom'],
                'nom' => $validated['nom'],
                'datenaissance' => $validated['datenaissance'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'codeJournaliste' => $validated['codeJournaliste'],
                'role' => 'journalist',
                'profile_photo_path' => $photoPath,
                'email_verified_at'=>Null,

            ]);
            event(new Registered($user));
            Auth::login($user);

          
            // Mail::to($user->email)->send(new WelcomeMail($user->email));
            // Return user details along with the token
                return response()->json([
                    'message' => 'Inscription réussie',
                    'user' => [
                        'id' => $user->id,
                        'prenom' => $user->prenom,
                        'nom' => $user->nom,
                        'datenaissance' => $user->datenaissance,
                        'email' => $user->email,
                        'role' => $user->role,
                        'email_verified_at' => $user->email_verified_at, // <- Ajoute ça
                        'profile_photo_path' => $user->profile_photo_path,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ],
                    'token' => $user->createToken('authtoken')->plainTextToken,
                ], 201);
        } else {
            // Si le code journaliste n'est pas fourni ou incorrect, créer un utilisateur sans code
            $user = User::create([
                'prenom' => $validated['prenom'],
                'nom' => $validated['nom'],
                'datenaissance' => $validated['datenaissance'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'profile_photo_path' => $photoPath,
                'role' => 'user',
                'email_verified_at'=>Null,
            ]);

            event(new Registered($user));
             Auth::login($user);

            // Mail::to($user->email)->send(new WelcomeMail($user->email));

            // Return user details along with the token
            return response()->json([
                    'message' => 'Inscription réussie',
                    'user' => [
                        'id' => $user->id,
                        'prenom' => $user->prenom,
                        'nom' => $user->nom,
                        'datenaissance' => $user->datenaissance,
                        'email' => $user->email,
                        'role' => $user->role,
                        'email_verified_at' => $user->email_verified_at, 
                        'profile_photo_path' => $user->profile_photo_path,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ],
                    'token' => $user->createToken('authtoken')->plainTextToken,
                ], 201);
         
            
        }
    }
    
    public function updateprofile(Request $request)
    {    
      
        $user =User::find($request->id);
       
       // Validate the request data (optional but recommended)
        $validated = $request->validate([
            'prenom' => ['required','string', 'max:255'],
            'nom' => ['required','string', 'max:255'],
            'datenaissance' => ['required','date'],
            'email' => ['required','nullable', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id], //ne pas valider email si nest pas changer
            'bio'=>['string','nullable'],
            'profile_photo_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
            $user->nom=$request->nom;
            $user->prenom=$request->prenom;
            $user->datenaissance=$request->datenaissance;
            $user->email=$request->email;
            $user->bio=$request->bio;
         
        // Gestion de la photo de profil
        if ($request->file('profile_photo_path')) {
            if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
        $imagePath = $request->file('profile_photo_path')->store('profile-photos', 'public');
        $user->profile_photo_path = $imagePath;
        }
     

        // Update user details
        $user->update();
    
        return response()->json($user);
    }
  

        public function getJournalists()
        {
            // Récupérer les utilisateurs ayant le rôle "journalist"
            $journalists = User::where('role', 'journalist')->get();
             return response()->json($journalists);
        }
       
}
