<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matiere;

class MatiereController extends Controller
{
    public function getMatiere()
    {
        $data = Matiere::orderBy('nom')
            ->orderBy('coefficient', 'asc')
            ->get();

        return response()->json($data, 200);
    }

    public function createMatiere(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:120',
            'coefficient' => 'required|max:10',
        ]);

        $matiere = Matiere::create($request->all());

        return response()->json([
            'status' => true,
            'objet' => $matiere
        ], 201);
    }

    public function updateMatiere(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|max:100',
            'coefficient' => 'required|max:20',
        ]);

        $matiere = Matiere::find($id);

        if (!$matiere) {
            return response()->json([
                'status' => false,
                'message' => 'Matière introuvable'
            ], 404);
        }

        $matiere->update($request->all());

        return response()->json([
            'status' => true,
            'objet' => $matiere
        ], 200);
    }

    public function deleteMatiere(string $id)
    {
        $matiere = Matiere::find($id);

        if (!$matiere) {
            return response()->json([
                'status' => false,
                'message' => 'Matière introuvable'
            ], 404);
        }

        $matiere->delete();

        return response()->json([
            'status' => true,
            'message' => 'Matière supprimée avec succès'
        ], 200);
    }
}