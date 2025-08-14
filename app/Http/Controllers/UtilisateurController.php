<?php

namespace App\Http\Controllers;

//use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class UtilisateurController extends Controller
{
    // Affiche la liste des utilisateurs
    public function index()
    {
        $utilisateurs = User::all(); // Vous pouvez ajouter des filtres comme la pagination si nécessaire
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    // Affiche le formulaire de création d'un utilisateur
    public function create()
    {
        return view('utilisateurs.create');
    }

    // Enregistre un nouvel utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'Nom' => 'required',
            'Prenom' => 'required',
            'Username' => 'required|unique:utilisateurs',
            'Email' => 'required|email|unique:utilisateurs',
            'Telephone' => 'required',
            'password' => 'required|min:6',
        ]);

        User::create([
            'Nom' => $request->Nom,
            'Prenom' => $request->Prenom,
            'Username' => $request->Username,
            'Email' => $request->Email,
            'Telephone' => $request->Telephone,
            'password' => Hash::make($request->password), // Utilisez Hash::make
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès');
    }

    // Affiche les détails d'un utilisateur
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // Affiche le formulaire pour modifier un utilisateur
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Met à jour un utilisateur
    public function update(Request $request, User $user)
    {
        $request->validate([
            'Nom' => 'required',
            'Prenom' => 'required',
            'Username' => 'required',
            'Email' => 'required|email',
            'Telephone' => 'required',
        ]);

        $user->update($request->all());

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès');
    }

    // Supprime un utilisateur
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès');
    }

    public function showLoginForm()
{
    return view('utilisateurs.login');
}

public function login(Request $request)
{
    // Validation des entrées
    $credentials = $request->validate([
        'Username' => 'required|string',
        'password' => 'required|string',
    ]);

    // Authentification de l'utilisateur
    if (Auth::attempt([
        'Username' => $credentials['Username'], 
        'password' => $credentials['password']])) {
        // Regénération de la session
        $request->session()->regenerate();

        return redirect()->intended('/users')->with('success', 'Connexion réussie.');
    }

    // Retour avec un message d'erreur en cas d'échec
    return back()->withErrors([
        'Username' => 'Nom d\'utilisateur ou mot de passe incorrect.',
    ])->onlyInput('Username'); // Garde l'username dans le formulaire
}
public function logout(Request $request)
{
    Auth::logout(); // Déconnecter l'utilisateur
    $request->session()->invalidate(); // Invalider la session
    $request->session()->regenerateToken(); // Générer un nouveau token CSRF

    return redirect()->route('login')->with('success', 'Déconnexion réussie.');
}


}
