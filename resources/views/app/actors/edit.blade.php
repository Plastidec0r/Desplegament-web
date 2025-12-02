<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Actor
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('actors.update', $actor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nom -->
                    <div class="mb-6">
                        <x-input-label for="name" value="Nom"/>
                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full"
                            value="{{ old('name', $actor->name) }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-2"/>
                    </div>

                    <!-- Cognom -->
                    <div class="mb-6">
                        <x-input-label for="surname" value="Cognom"/>
                        <x-text-input
                            id="surname"
                            name="surname"
                            type="text"
                            class="mt-1 block w-full"
                            value="{{ old('surname', $actor->surname) }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('surname')" class="mt-2"/>
                    </div>

                    <!-- Data Naixement -->
                    <div class="mb-6">
                        <x-input-label for="birthdate" value="Data naixement"/>
                        <x-text-input
                            id="birthdate"
                            name="birthdate"
                            type="date"
                            class="mt-1 block w-full"
                            value="{{ old('birthdate', $actor->birthdate) }}"
                            required
                        />
                        <x-input-error :messages="$errors->get('birthdate')" class="mt-2"/>
                    </div>

                    <!-- URL Perfil -->
                    <div class="mb-6">
                        <x-input-label for="url_profile" value="URL Perfil"/>
                        <x-text-input
                            id="url_profile"
                            name="url_profile"
                            type="text"
                            class="mt-1 block w-full"
                            value="{{ old('url_profile', $actor->url_profile) }}"
                        />
                        <x-input-error :messages="$errors->get('url_profile')" class="mt-2"/>
                    </div>

                    <!-- Botó -->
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

