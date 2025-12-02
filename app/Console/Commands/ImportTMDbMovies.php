<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TMDbService;
use App\Models\Movie;
use App\Models\Actor;

class ImportTMDbMovies extends Command
{
    protected $signature = 'tmdb:import {pages=1}';
    protected $description = 'Importa pel·lícules i actors de TMDb';

    public function __construct(protected TMDbService $tmdb)
    {
        parent::__construct();
    }

    public function handle()
    {
        $pages = $this->argument('pages');

        for ($i = 1; $i <= $pages; $i++) {
            $movies = $this->tmdb->getNowPlayingMovies($i);

            foreach ($movies as $data) {
                $details = $this->tmdb->getMovieDetails($data['id']);

                // Crear o actualitzar la pel·lícula
                $movie = Movie::updateOrCreate(
                    [
                        'tmdb_id' => $details['id'],
                        'title' => $details['title'],
                        'synopsis' => $details['overview'],
                        'release_date' => $details['release_date'] ?? null,
                        'url_poster' => isset($details['poster_path']) ? 'https://image.tmdb.org/t/p/w500'.$details['poster_path'] : null,
                    ]
                );

                // Afegir actors
                if (isset($details['credits']['cast'])) {
                    foreach ($details['credits']['cast'] as $cast) {
                        $actor = Actor::firstOrCreate(
                            [
                                'tmdb_id' => $cast['id'],
                                'name' => $cast['name'],
                                'surname' => '', // separació opcional de cognoms
                            ]
                        );

                        $movie->actors()->syncWithoutDetaching([
                            $actor->id => ['character' => $cast['character'] ?? '']
                        ]);
                    }
                }

                $this->info("Importada: {$movie->title}");
            }
        }

        $this->info("Importació completada!");
    }
}
