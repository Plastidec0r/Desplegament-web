<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Pel·lícula
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('movies.update', $movie) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Títol --}}
                    <div class="mb-6">
                        <x-input-label for="title" value="Títol" />
                        <x-text-input
                            id="title"
                            name="title"
                            type="text"
                            class="mt-1 block w-full"
                            value="{{ old('title', $movie->title) }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('title')" class="mt-2"/>
                    </div>

                    {{-- Sinopsi --}}
                    <div class="mb-6">
                        <x-input-label for="synopsis" value="Sinopsi" />
                        <textarea
                            id="synopsis"
                            name="synopsis"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            rows="4"
                        >{{ old('synopsis', $movie->synopsis) }}</textarea>
                        <x-input-error :messages="$errors->get('synopsis')" class="mt-2"/>
                    </div>

                    {{-- Data Estrena --}}
                    <div class="mb-6">
                        <x-input-label for="release_date" value="Data d'Estrena" />
                        <x-text-input
                            id="release_date"
                            name="release_date"
                            type="date"
                            class="mt-1 block w-full"
                            value="{{ old('release_date', $movie->release_date) }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('release_date')" class="mt-2"/>
                    </div>

                    {{-- URL Pòster --}}
                    <div class="mb-6">
                        <x-input-label for="url_poster" value="URL del Pòster" />
                        <x-text-input
                            id="url_poster"
                            name="url_poster"
                            type="text"
                            class="mt-1 block w-full"
                            value="{{ old('url_poster', $movie->url_poster) }}"
                        />
                        <x-input-error :messages="$errors->get('url_poster')" class="mt-2"/>
                    </div>

                    {{-- Actors --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Actors</h3>

                        <div class="space-y-4">
                            @foreach($actors as $actor)
                                @php
                                    $assigned = $movie->actors->contains($actor->id);
                                    $character = $assigned ? $movie->actors->find($actor->id)->pivot->character : '';
                                @endphp

                                <div class="p-4 border rounded-lg bg-gray-50">

                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox"
                                               name="actors[{{ $actor->id }}][checked]"
                                               value="1"
                                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                               {{ $assigned ? 'checked' : '' }}>

                                        <span>
                                            {{ $actor->name }} {{ $actor->surname }}
                                        </span>
                                    </label>

                                    <x-input-label class="mt-3" value="Personatge"/>
                                    <x-text-input
                                        name="actors[{{ $actor->id }}][character]"
                                        type="text"
                                        class="mt-1 block w-full"
                                        placeholder="Nom del personatge"
                                        value="{{ old('actors.' . $actor->id . '.character', $character) }}"
                                    />
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Botó --}}
                    <div class="mt-6">
                        <x-primary-button>
                            Actualitzar
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>

