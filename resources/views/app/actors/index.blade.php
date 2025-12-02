<x-app-layout>

    <div class="max-w-6xl mx-auto py-10">

        <h1 class="text-3xl font-bold mb-6">Llista d'actors</h1>

        @auth
            @if(auth()->user()->role === 'editor' || auth()->user()->role === 'admin')
        <a href="{{ route('actors.create') }}"
           class="inline-block bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition mb-6">
            Nou Actor
        </a>
        @endif
        @endauth

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Nom</th>
                        <th class="px-6 py-3 font-semibold">Cognoms</th>
                        <th class="px-6 py-3 font-semibold">Data naixement</th>
                        <th class="px-6 py-3 font-semibold text-center">Accions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($actors as $actor)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $actor->name }}</td>
                            <td class="px-6 py-4">{{ $actor->surname }}</td>
                            <td class="px-6 py-4">{{ $actor->birthdate }}</td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">

                                    @auth
                                    @if(auth()->user()->role === 'editor' || auth()->user()->role === 'admin')
                                        {{-- Botó Editar --}}
                                    <a href="{{ route('actors.edit', $actor) }}"
                                       class="bg-blue-600 text-white px-3 py-1 rounded shadow hover:bg-blue-700 transition">
                                        Editar
                                    </a>

                                        {{-- Botó Eliminar --}}
                                    <form action="{{ route('actors.destroy', $actor) }}"
                                          method="POST"
                                          onsubmit="return confirm('Segur que vols eliminar aquest actor?');">
                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 text-white px-3 py-1 rounded shadow hover:bg-red-700 transition">
                                            Eliminar
                                        </button>
                                    @endif
                                    @endauth
                                    

                                    
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</x-app-layout>
