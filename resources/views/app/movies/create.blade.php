<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Crear Pel·lícula</h1>

        <form action="{{ route('movies.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Títol --}}
            <div>
                <x-input-label for="title" value="Títol" />
                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                    value="{{ old('title') }}" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            {{-- Any --}}
            <div>
                <x-input-label for="year" value="Any" />
                <x-text-input id="year" name="year" type="number" class="mt-1 block w-full"
                    value="{{ old('year') }}" required />
                <x-input-error :messages="$errors->get('year')" class="mt-2" />
            </div>

            {{-- Sinopsi --}}
            <div>
                <x-input-label for="synopsis" value="Sinopsi" />
                <textarea id="synopsis" name="synopsis"
                    class="mt-1 block w-full rounded-md border-gray-300">{{ old('synopsis') }}</textarea>
                <x-input-error :messages="$errors->get('synopsis')" class="mt-2" />
            </div>

            {{-- Data Estrena --}}
                    <div class="mb-6">
                        <x-input-label for="release_date" value="Data d'Estrena" />
                        <x-text-input
                            id="release_date"
                            name="release_date"
                            type="date"
                            class="mt-1 block w-full"
                            required
                        />
                        <x-input-error :messages="$errors->get('release_date')" class="mt-2"/>
                    </div>

            {{-- Poster --}}
            <div>
                <x-input-label for="poster_url" value="URL del Pòster" />
                <x-text-input id="poster_url" name="poster_url" type="text" class="mt-1 block w-full"
                    value="{{ old('poster_url') }}" />
                <x-input-error :messages="$errors->get('poster_url')" class="mt-2" />
            </div>

            {{-- Botó --}}
            <x-primary-button>
                Crear Pel·lícula
            </x-primary-button>
        </form>
    </div>
</x-app-layout>
