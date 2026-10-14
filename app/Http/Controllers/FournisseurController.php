<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    /**
     * Afficher la liste des fournisseurs.
     */
    public function index()
    {
        $fournisseurs = Fournisseur::all();

        return response()->json($fournisseurs);
    }

    /**
     * Ajouter un fournisseur.
     */
    public function store(Request $request)
    {
        $fournisseur = Fournisseur::create([
            'nom' => $request->nom,
            'contact' => $request->contact,
            'adresse' => $request->adresse,
        ]);

        return response()->json($fournisseur, 201);
    }

    /**
     * Afficher un fournisseur.
     */
    public function show(string $id)
{
    $fournisseur = Fournisseur::findOrFail($id);

    return response()->json($fournisseur);
}

    /**
     * Modifier un fournisseur.
     */
    public function update(Request $request, string $id)
{
    $fournisseur = Fournisseur::findOrFail($id);

    $fournisseur->update([
        'nom' => $request->nom,
        'contact' => $request->contact,
        'adresse' => $request->adresse,
    ]);

    return response()->json($fournisseur);
}

    /**
     * Supprimer un fournisseur.
     */
    public function destroy(string $id)
{
    $fournisseur = Fournisseur::findOrFail($id);

    $fournisseur->delete();

    return response()->json([
        'message' => 'Fournisseur supprimé avec succès'
    ]);
}
}
