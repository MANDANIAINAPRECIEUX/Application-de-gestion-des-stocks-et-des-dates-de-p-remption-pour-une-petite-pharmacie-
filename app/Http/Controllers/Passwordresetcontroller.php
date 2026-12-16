<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    /**
     * Mot de passe oublié (public).
     *
     * Un lien de réinitialisation est envoyé par e-mail à l'adresse du
     * compte (Administrateur ou Employé).
     *
     * La réponse est toujours identique, que le compte existe ou non,
     * afin de ne révéler aucune adresse.
     */
    public function forgot(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            Password::sendResetLink([
                'email' => $request->email,
            ]);
        } catch (\Throwable $e) {
            // Erreur d'envoi (SMTP...) : consignée dans storage/logs
            report($e);
        }

        return response()->json([
            'message' => 'Si ce compte existe, un e-mail contenant un lien de réinitialisation vient d\'être envoyé.',
        ]);
    }

    /**
     * Nouveau mot de passe avec le lien reçu par e-mail (public).
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {

                // Le cast "hashed" du modèle chiffre le mot de passe
                $user->forceFill(['password' => $password])->save();

                // Déconnecter toutes les sessions existantes
                $user->tokens()->delete();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Mot de passe modifié avec succès.',
            ]);
        }

        return response()->json([
            'message' => 'Ce lien est invalide ou a expiré. Veuillez refaire une demande.',
        ], 422);
    }
}
