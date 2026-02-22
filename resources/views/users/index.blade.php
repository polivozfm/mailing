<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Usuarios (autenticados)</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <form class="flex gap-3">
            <input name="email" value="{{ request('email') }}" class="border rounded px-3 py-2" placeholder="Filtrar por email" />
            <select name="is_active" class="border rounded px-3 py-2">
                <option value="">Estado</option>
                <option value="1" @selected(request('is_active')==='1')>Activo</option>
                <option value="0" @selected(request('is_active')==='0')>Inactivo</option>
            </select>
            <button class="rounded bg-gray-900 text-white px-4">Filtrar</button>
        </form>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Email</th>
                    <th class="text-left p-3">Nombre</th>
                    <th class="text-left p-3">UID</th>
                    <th class="text-left p-3">Activo</th>
                    <th class="text-left p-3">Último login</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $u)
                    <tr class="border-t">
                        <td class="p-3">{{ $u->email }}</td>
                        <td class="p-3">{{ $u->name }}</td>
                        <td class="p-3 font-mono text-xs">{{ $u->firebase_uid }}</td>
                        <td class="p-3">{{ $u->is_active ? 'Sí' : 'No' }}</td>
                        <td class="p-3">{{ $u->last_login_at?->toDateTimeString() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-app-layout>
