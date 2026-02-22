<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Newsletters</h2>
            <a href="{{ route('newsletters.create') }}" class="rounded bg-indigo-600 text-white px-4 py-2">Nueva</a>
        </div>
    </x-slot>

    <div class="p-6 space-y-4">
        @if(session('status'))
            <div class="bg-green-50 text-green-700 p-3 rounded">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded">{{ implode(' ', $errors->all()) }}</div>
        @endif

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Asunto</th>
                    <th class="text-left p-3">Programada</th>
                    <th class="text-left p-3">Estado</th>
                    <th class="text-left p-3">Enviados</th>
                    <th class="text-left p-3">Fallidos</th>
                    <th class="text-left p-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($newsletters as $n)
                    <tr class="border-t">
                        <td class="p-3">{{ $n->subject }}</td>
                        <td class="p-3">{{ $n->date_send->toDateTimeString() }}</td>
                        <td class="p-3">{{ $n->status }}</td>
                        <td class="p-3">{{ $n->sent_count }}/{{ $n->total_recipients }}</td>
                        <td class="p-3">{{ $n->failed_count }}</td>
                        <td class="p-3 flex gap-2">
                            @if($n->status === 'pending')
                                <a class="text-indigo-700 hover:underline" href="{{ route('newsletters.edit',$n) }}">Editar</a>
                                <form method="POST" action="{{ route('newsletters.destroy', $n) }}"
                                      onsubmit="return confirm('¿Eliminar newsletter?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700 hover:underline">Eliminar</button>
                                </form>
                            @else
                                <span class="text-gray-500">Bloqueada</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $newsletters->links() }}
    </div>
</x-app-layout>

