<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TMDbService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.tmdb.api_key');
        $this->baseUrl = config('services.tmdb.base_url');
    }

    public function getPopularMovies(int $page = 1): array
    {
        $response = Http::get("{$this->baseUrl}movie/popular", [
            'api_key' => $this->apiKey,
            'language' => 'es-ES',
            'page' => $page,
        ]);

        return $response->json()['results'] ?? [];
    }

    public function getNowPlayingMovies(int $page = 1): array
    {
        $response = Http::get("{$this->baseUrl}movie/now_playing", [
            'api_key' => $this->apiKey,
            'language' => 'es-ES',
            'page' => $page,
            'region' => 'es',
        ]);

        return $response->json()['results'] ?? [];
    }

    public function getMovieDetails(int $movieId): array
    {
        $response = Http::get("{$this->baseUrl}movie/{$movieId}", [
            'api_key' => $this->apiKey,
            'language' => 'es-ES',
            'append_to_response' => 'credits',
        ]);

        return $response->json();
    }
}
