<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Crear Actor</h1>

        <form action="{{ route('actors.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Nom --}}
            <div>
                <x-input-label for="name" value="Nom" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                    value="{{ old('name') }}" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- Cognom --}}
            <div>
                <x-input-label for="surname" value="Cognom" />
                <x-text-input id="surname" name="surname" type="text" class="mt-1 block w-full"
                    value="{{ old('surname') }}" required />
                <x-input-error :messages="$errors->get('surname')" class="mt-2" />
            </div>

            {{-- Data Naixement --}}
            <div>
                <x-input-label for="birthdate" value="Data de Naixement" />
                <x-text-input id="birthdate" name="birthdate" type="date" class="mt-1 block w-full"
                    value="{{ old('birthdate') }}" required />
                <x-input-error :messages="$errors->get('birthdate')" class="mt-2" />
            </div>

            {{-- URL Perfil --}}
            <div>
                <x-input-label for="url_profile" value="URL Perfil" />
                <x-text-input id="url_profile" name="url_profile" type="text" class="mt-1 block w-full"
                    value="{{ old('url_profile') }}" />
                <x-input-error :messages="$errors->get('url_profile')" class="mt-2" />
            </div>

            {{-- Botó --}}
            <x-primary-button>
                Crear Actor
            </x-primary-button>
        </form>
    </div>
</x-app-layout>

