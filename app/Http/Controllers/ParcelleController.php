<?php

namespace App\Http\Controllers;

use App\Models\Parcelle;
use Illuminate\Http\Request;

class ParcelleController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:255',
            'superficie' => 'required|numeric|min:0.1',
            'culture'    => 'required|string|max:255',
        ]);

        try {
            $parcelle = Parcelle::create($validated);

            return response()->json([
                'success'  => true,
                'message'  => 'Parcelle « ' . $parcelle->nom . ' » enregistrée avec succès dans MongoDB Atlas !',
                'parcelle' => $parcelle,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur MongoDB : ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:255',
            'superficie' => 'required|numeric|min:0.1',
            'culture'    => 'required|string|max:255',
             'type_sol'   => 'nullable|string|max:255',
]);
$validated['type_sol'] = $validated['type_sol'] ?? 'Argilo-limoneux';
      

        try {
            $parcelle = Parcelle::findOrFail($id);
            $parcelle->update($validated);

            return response()->json([
                'success'  => true,
                'message'  => 'Parcelle « ' . $parcelle->nom . ' » mise à jour !',
                'parcelle' => $parcelle,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification : ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $parcelle = Parcelle::findOrFail($id);
            $nom = $parcelle->nom;
            $parcelle->delete();

            return response()->json([
                'success' => true,
                'message' => 'Parcelle « ' . $nom . ' » supprimée de MongoDB Atlas.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage(),
            ], 500);
        }
    }
}
