<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs
     */
    public function index()
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'role',
            'created_at'
        )
        ->orderBy('id', 'desc')
        ->get();

        return response()->json([
            'users' => $users,
        ]);
    }


    /**
     * Créer un utilisateur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                'in:ADMIN,USER',
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at,
            ],
        ], 201);
    }


    /**
     * Modifier un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',

            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],

            'password' => [
                'sometimes',
                'nullable',
                'string',
                'min:8',
            ],

            'role' => [
                'sometimes',
                'required',
                'in:ADMIN,USER',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Nom
        |--------------------------------------------------------------------------
        */

        if (array_key_exists('name', $validated)) {
            $user->name = $validated['name'];
        }


        /*
        |--------------------------------------------------------------------------
        | Email
        |--------------------------------------------------------------------------
        */

        if (array_key_exists('email', $validated)) {
            $user->email = $validated['email'];
        }


        /*
        |--------------------------------------------------------------------------
        | Mot de passe
        |--------------------------------------------------------------------------
        */

        $passwordChanged = false;

        if (
            array_key_exists('password', $validated)
            && !empty($validated['password'])
        ) {
            $user->password = Hash::make(
                $validated['password']
            );

            $passwordChanged = true;
        }


        /*
        |--------------------------------------------------------------------------
        | Rôle
        |--------------------------------------------------------------------------
        */

        if (array_key_exists('role', $validated)) {
            $user->role = $validated['role'];
        }


        $user->save();


        /*
        |--------------------------------------------------------------------------
        | Après un changement de mot de passe par l'admin, les anciennes
        | sessions de l'utilisateur sont fermées
        | (sauf si l'admin modifie son propre compte).
        |--------------------------------------------------------------------------
        */

        if ($passwordChanged && $request->user()->id !== $user->id) {
            $user->tokens()->delete();
        }


        return response()->json([
            'message' => 'Utilisateur modifié avec succès',

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at,
            ],
        ]);
    }


    /**
     * Supprimer un utilisateur
     */
    public function destroy(Request $request, User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | Empêcher la suppression de son propre compte
        |--------------------------------------------------------------------------
        */

        if (
            $request->user()
            && $request->user()->id === $user->id
        ) {
            return response()->json([
                'message' => 'Vous ne pouvez pas supprimer votre propre compte.',
            ], 403);
        }


        /*
        |--------------------------------------------------------------------------
        | Suppression
        |--------------------------------------------------------------------------
        */

        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès',
        ]);
    }
}
