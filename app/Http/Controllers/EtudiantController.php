<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{

    public function getEtudiants()
    {
        $data = Etudiant::orderBy('nom')
            ->orderBy('prenom', 'asc')
            ->get();
        return response()->json($data, 200);
    }


   public function createEtudiant(Request $request)
{
    $request->validate([
        'prenom' => 'required|max:150',
        'nom' => 'required|max:90',
        'email' => 'required|unique:etudiants|max:60',
        'telephone' => 'required|unique:etudiants|max:20',
    ]);
    $etudiant = Etudiant::create($request->all());

    return response()->json([
        'status' => true,
        'objet' => $etudiant
    ], 201);
} 
    public function updateEtudiant(Request $request, string $id) {
        $request->validate([
     'prenom' => 'required|max:170',
        'nom' => 'required|max:60',
        'email' => 'required|max:70',
        'telephone' => 'required|max:23',
]);
    } 


    public function deleteEtudiant(string $id) {
          $etudiant = Etudiant::find($id);

    if (!$etudiant) {
        return response()->json([
            'status' => false,
            'message' => 'Étudiant introuvable'
        ], 404);
    }

    $etudiant->delete();

    return response()->json([
        'status' => true,
        'message' => 'Étudiant supprimé avec succès'
    ], 204);
    }
}
