<x-app-layout>
    <div class="max-w-3xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-4">{{ $movie->title }}</h1>

        @if($movie->url_poster)
            <img src="{{ $movie->url_poster }}" alt="{{ $movie->title }}" class="w-64 rounded mb-4">
        @endif

        <p class="mb-2"><strong>Data d’estrena:</strong> {{ $movie->release_date }}</p>
        <p class="mb-4"><strong>Sinopsi:</strong> {{ $movie->synopsis }}</p>

        <h2 class="text-xl font-semibold mb-2">Actors</h2>
        <ul class="list-disc list-inside">
            @foreach($movie->actors as $actor)
                <li>{{ $actor->name }} {{ $actor->surname }} <span class="text-gray-500">({{ $actor->pivot->character }})</span></li>
            @endforeach
        </ul>

        <a href="{{ route('movies.index') }}" class="inline-block mt-6 text-blue-600 hover:underline">← Tornar a la llista</a>
    </div>
</x-app-layout>
