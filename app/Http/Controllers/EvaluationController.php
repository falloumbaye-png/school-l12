<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Evaluation;
use App\Models\Matiere;
use Exception;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function donnerNote(Request $request){
        try {
        $etudiant = Etudiant::findOrFail($request-> etudiant_id);
        $matiere = Matiere::findOrFail($request-> matiere_id);
        $ev = Evaluation::create([
              'etudiant_id' => $etudiant->id,
              'matiere_id' => $matiere->id,
              'note' =>$request->note,
              'date' =>$request->date
        ]);
        return response()->json([
            'status' => false,
            'object'=>$ev
        ], 201);
        } catch (Exception $e) {
            return response()->json([
                'satatus'=>false,
                'message'=>$e->getMessage()
            ],400);
        }
    }
}
