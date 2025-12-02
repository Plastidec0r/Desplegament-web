<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use App\Models\Movie;
use App\Models\Cast;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // Mètode per mostrar el detall
    public function show(Movie $movie)
    {
        // Carrega actors relacionats
        $movie->load('actors');

        return view('app.movies.show', compact('movie'));
    }

    /**
     * Mostrar totes les pel·lícules
     */
    public function index()
    {
        $movies = Movie::with('actors')->get();
        return view('app.movies.index', compact('movies'));
    }

    /**
     * Formulari de creació
     */
    public function create()
    {
        $actors = Actor::all();
        return view('app.movies.create', compact('actors'));
    }

    /**
     * Guardar una pel·lícula nova
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'synopsis'     => 'nullable|string',
            'release_date' => 'nullable|date',
            'url_poster'   => 'nullable|string',
        ]);

        $movie = Movie::create($validated);

        // Gestionar relació N:M + pivot character
        $syncData = [];
        foreach ($request->actors ?? [] as $actorId => $data) {
            if (isset($data['checked'])) {
                $syncData[$actorId] = [
                    'character' => $data['character'] ?? null,
                ];
            }
        }

        $movie->actors()->sync($syncData);

        return redirect()->route('movies.index')->with('success', 'Pel·lícula creada correctament.');
    }

    /**
     * Formulari d'edició
     */
    public function edit(Movie $movie)
    {
        $actors = Actor::all();
        return view('app.movies.edit', compact('movie', 'actors'));
    }

    /**
     * Actualitzar una pel·lícula
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'synopsis'     => 'nullable|string',
            'release_date' => 'nullable|date',
            'url_poster'   => 'nullable|string',
        ]);

        $movie->update($validated);

        // Sync d’actors + personatges
        $syncData = [];
        foreach ($request->actors ?? [] as $actorId => $data) {
            if (isset($data['checked'])) {
                $syncData[(int)$actorId] = [
                    'character' => $data['character'] ?? null,
                ];
            }
        }

        $movie->actors()->sync($syncData);

        return redirect()->route('movies.index')->with('success', 'Pel·lícula actualitzada correctament.');
    }

    /**
     * Eliminar una pel·lícula
     */
    public function destroy(Movie $movie)
    {
        $movie->actors()->detach();
        $movie->delete();

        return redirect()->route('movies.index')->with('success', 'Pel·lícula eliminada correctament.');
    }

}
