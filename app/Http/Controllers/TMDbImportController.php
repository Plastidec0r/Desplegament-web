<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class TMDbImportController extends Controller
{
    public function import(Request $request)
    {
        // Opcional: llegir el número de pàgines des del formulari
        $pages = $request->input('pages', 1);

        // Crida el command ImportTMDbMovies
        Artisan::call('tmdb:import', [
            'pages' => $pages
        ]);

        // Recupera la sortida del command
        $output = Artisan::output();

        return redirect()->back()->with('success', "Importació completada! Sortida: $output");
    }
}
