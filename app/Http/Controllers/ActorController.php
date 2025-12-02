<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;

class ActorController extends Controller
{
    /**
     * Llista d’actors
     */
    public function index()
    {
        $actors = Actor::all();
        return view('app.actors.index', compact('actors'));
    }

    /**
     * Formulari creació
     */
    public function create()
    {
        return view('app.actors.create');
    }

    /**
     * Guardar actor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'surname'    => 'required|string|max:255',
            'birthdate'  => 'nullable|date',
            'url_profile'=> 'nullable|string|max:255',
        ]);

        Actor::create($validated);

        return redirect()->route('actors.index')
                         ->with('success', 'Actor creat correctament.');
    }

    /**
     * Formulari edició
     */
    public function edit(Actor $actor)
    {
        return view('app.actors.edit', compact('actor'));
    }

    /**
     * Actualitzar actor
     */
    public function update(Request $request, Actor $actor)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'surname'    => 'required|string|max:255',
            'birthdate'  => 'nullable|date',
            'url_profile'=> 'nullable|string|max:255',
        ]);

        $actor->update($validated);

        return redirect()->route('actors.index')
                         ->with('success', 'Actor actualitzat correctament.');
    }

    /**
     * Eliminar actor
     */
    public function destroy(Actor $actor)
    {
        // Desassociem abans d’esborrar
        $actor->movies()->detach();

        $actor->delete();

        return redirect()->route('actors.index')
                         ->with('success', 'Actor eliminat correctament.');
    }
}
