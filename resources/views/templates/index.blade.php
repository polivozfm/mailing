<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">HTML Templates</h2>
            <a href="{{ route('templates.create') }}" class="rounded bg-indigo-600 text-white px-4 py-2">Nuevo</a>
        </div>
    </x-slot>

    <div class="p-6 space-y-4">
        @if(session('status'))
            <div class="bg-green-50 text-green-700 p-3 rounded">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded">
                {{ implode(' ', $errors->all()) }}
            </div>
        @endif

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Nombre</th>
                    <th class="text-left p-3">Creado</th>
                    <th class="text-left p-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($templates as $t)
                    <tr class="border-t">
                        <td class="p-3">{{ $t->name }}</td>
                        <td class="p-3">{{ $t->created_at->toDateTimeString() }}</td>
                        <td class="p-3 flex gap-2">
                            <a class="text-indigo-700 hover:underline" href="{{ route('templates.edit', $t) }}">Editar</a>
                            <form method="POST" action="{{ route('templates.destroy', $t) }}"
                                  onsubmit="return confirm('¿Eliminar template?')">
                                @csrf @method('DELETE')
                                <button class="text-red-700 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $templates->links() }}
    </div>
</x-app-layout>

