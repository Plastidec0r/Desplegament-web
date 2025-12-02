<x-app-layout>
    <div class="max-w-6xl mx-auto py-10">

        <h1 class="text-3xl font-bold mb-6">Llista de Pel·lícules</h1>

        <hr class="my-8">
        <div id="app">
            <poster-carousel 
                :movies='@json($movies)' 
                base-url="{{ url('movies') }}">
            </poster-carousel>
        </div>
        <hr class="my-8">


        @auth
            @if(auth()->user()->role === 'editor' || auth()->user()->role === 'admin')
                <div class="flex items-center mb-6 gap-4">

                    {{-- Botó Crear Pel·lícula --}}
                    <a href="{{ route('movies.create') }}"
                       class="inline-block bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                        Nova Pel·lícula
                    </a>

                    {{-- Formulari Importar TMDb --}}
                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('tmdb.import') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="number" name="pages" value="1" min="1"
                                   class="w-20 px-2 py-1 rounded border" placeholder="Pàgines">
                            <button type="submit"
                                    class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 transition">
                                Importar TMDb
                            </button>
                        </form>
                    @endif

                </div>
            @endif
        @endauth

        {{-- Missatge d’èxit --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 whitespace-pre-line">
                {!! session('success') !!}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Pòster</th>
                        <th class="px-6 py-3 font-semibold">Títol</th>
                        <th class="px-6 py-3 font-semibold">Data Estrena</th>
                        <th class="px-6 py-3 font-semibold">Actors</th>
                        <th class="px-6 py-3 font-semibold text-center">Accions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($movies as $movie)
                        <tr class="border-b hover:bg-gray-50 cursor-pointer transition-colors duration-200"
                            onclick="if(!event.target.closest('button') && !event.target.closest('a') && !event.target.closest('form')) window.location='{{ route('movies.show', $movie) }}'">

                            {{-- Pòster --}}
                            <td class="px-6 py-4">
                                @if($movie->url_poster)
                                    <img src="{{ $movie->url_poster }}" alt="{{ $movie->title }}" class="h-16 w-auto rounded">
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>

                            {{-- Títol --}}
                            <td class="px-6 py-4">{{ $movie->title }}</td>

                            {{-- Data Estrena --}}
                            <td class="px-6 py-4">{{ $movie->release_date }}</td>

                            {{-- Actors --}}
                            <td class="px-6 py-4">
                                @forelse($movie->actors as $actor)
                                    <span class="block">
                                        {{ $actor->name }} {{ $actor->surname }}
                                        <span class="text-gray-500">({{ $actor->pivot->character }})</span>
                                    </span>
                                @empty
                                    <span class="text-gray-400">—</span>
                                @endforelse
                            </td>

                            {{-- Accions --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">

                                    @auth
                                    @if(auth()->user()->role === 'editor' || auth()->user()->role === 'admin')
                                        <a href="{{ route('movies.edit', $movie) }}"
                                           class="bg-blue-600 text-white px-3 py-1 rounded shadow hover:bg-blue-700 transition">
                                            Editar
                                        </a>

                                        <form action="{{ route('movies.destroy', $movie) }}" method="POST"
                                              onsubmit="return confirm('Segur que vols eliminar aquesta pel·lícula?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 text-white px-3 py-1 rounded shadow hover:bg-red-700 transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif
                                    @endauth

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</x-app-layout>
