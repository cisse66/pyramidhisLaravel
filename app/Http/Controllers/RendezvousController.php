<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rendezvous;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RendezvousController extends Controller
{
    // Liste de tous les rendez-vous
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'secretaire') {
            // Le secrétaire voit tous les rendez-vous
            return response()->json(Rendezvous::with(['patient', 'secretaire'])->get());
        } else if ($user->role === 'patient') {
            // Le patient ne voit que ses demandes
            return response()->json(Rendezvous::with('secretaire')->where('patient_id', $user->id)->get());
        }

        return response()->json(['message'=>'Accès refusé'], 403);
    }

    // Créer un rendez-vous
   public function store(Request $request)
{
    $user = $request->user();

    if ($user->role === 'secretaire') {
        // Le secrétaire programme un rendez-vous pour un patient
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'date_rendezvous' => 'required|date',
            'heure_rendezvous' => 'required',
            'motif' => 'nullable|string',
        ]);

        $rendezvous = Rendezvous::create([
            'patient_id' => $request->patient_id,
            'secretaire_id' => $user->id,
            'date_rendezvous' => $request->date_rendezvous,
            'heure_rendezvous' => $request->heure_rendezvous,
            'motif' => $request->motif,
            'statut' => 'validé', // le secrétaire programme => validé directement
        ]);

        return response()->json($rendezvous, 201);
    } elseif ($user->role === 'patient') {
        // Le patient demande un rendez-vous
        $request->validate([
            'date_rendezvous' => 'required|date',
            'heure_rendezvous' => 'required',
            'motif' => 'nullable|string',
        ]);

        $rendezvous = Rendezvous::create([
            'patient_id' => $user->id,
            'secretaire_id' => null, // pas encore assigné
            'date_rendezvous' => $request->date_rendezvous,
            'heure_rendezvous' => $request->heure_rendezvous,
            'motif' => $request->motif,
            'statut' => 'demandé', // le patient demande => statut demandé
        ]);

        return response()->json($rendezvous, 201);
    } else {
        return response()->json(['message' => 'Accès refusé'], 403);
    }
}

    // Valider un rendez-vous (secrétaire)
    public function valider($id)
    {
        $user = Auth::user();
        if ($user->role !== 'secretaire') {
            return response()->json(['message'=>'Accès refusé'], 403);
        }

        $r = Rendezvous::findOrFail($id);
        $r->statut = 'validé';
        $r->secretaire_id = $user->id;
        $r->save();

        return response()->json($r);
    }

    // Refuser un rendez-vous (secrétaire)
    public function refuser($id)
    {
        $user = Auth::user();
        if ($user->role !== 'secretaire') {
            return response()->json(['message'=>'Accès refusé'], 403);
        }

        $r = Rendezvous::findOrFail($id);
        $r->statut = 'refusé';
        $r->secretaire_id = $user->id;
        $r->save();

        return response()->json($r);
    }



public function mesRendezvous()
{
    $user = Auth::user();

    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    if ($user->role !== 'patient') {
        return response()->json(['message' => 'Accès refusé'], 403);
    }

    return Response()->json(Rendezvous::where('patient_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get());
}

}
