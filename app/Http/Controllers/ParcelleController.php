<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParcelleRequest;
use App\Models\Parcelle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParcelleController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $statut = $request->query('statut');

        $parcelles = Parcelle::query()
            ->when($q, function ($query) use ($q) {
                $query->where('nom', 'like', "%{$q}%")
                    ->orWhere('culture', 'like', "%{$q}%");
            })
            ->when($statut && in_array($statut, Parcelle::STATUTS, true), function ($query) use ($statut) {
                $query->where('statut', $statut);
            })
            ->orderBy('nom')
            ->get();

        return view('parcelles.index', compact('parcelles', 'q', 'statut'));
    }

    public function create(): View
    {
        return view('parcelles.create');
    }

    public function store(StoreParcelleRequest $request): RedirectResponse
    {
        Parcelle::create($request->validated());

        return redirect()
            ->route('parcelles.index')
            ->with('success', 'Parcelle ajoutée avec succès.');
    }

    public function destroy(Parcelle $parcelle): RedirectResponse
    {
        $parcelle->delete();

        return redirect()
            ->route('parcelles.index')
            ->with('success', 'Parcelle supprimée avec succès.');
    }
}
