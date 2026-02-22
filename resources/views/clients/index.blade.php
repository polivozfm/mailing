<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl">Clientes (Firebase / Firestore)</h2>

            <a
                href="{{ route('clients.export', array_filter(array_merge($filters, ['cursor' => null]))) }}"
                class="rounded bg-gray-900 text-white px-4 py-2"
            >
                Exportar TXT (JSON para Newsletter)
            </a>
        </div>
    </x-slot>

    <div class="p-6 space-y-4">
        {{-- Filtros --}}
        <form method="GET" action="{{ route('clients.index') }}" class="bg-white rounded shadow p-4 grid grid-cols-1 md:grid-cols-6 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs text-gray-600">Correo (exact match)</label>
                <input name="correo" value="{{ $filters['correo'] ?? '' }}" class="border rounded w-full px-3 py-2" placeholder="correo@dominio.com" />
            </div>

            <div>
                <label class="block text-xs text-gray-600">UID</label>
                <input name="uid" value="{{ $filters['uid'] ?? '' }}" class="border rounded w-full px-3 py-2" placeholder="uid" />
            </div>

            <div>
                <label class="block text-xs text-gray-600">Plan</label>
                <input name="planId" value="{{ $filters['planId'] ?? '' }}" class="border rounded w-full px-3 py-2" placeholder="planId" />
            </div>

            <div>
                <label class="block text-xs text-gray-600">País</label>
                <input name="pais" value="{{ $filters['pais'] ?? '' }}" class="border rounded w-full px-3 py-2" placeholder="pais" />
            </div>

            <div>
                <label class="block text-xs text-gray-600">Género</label>
                <input name="genero" value="{{ $filters['genero'] ?? '' }}" class="border rounded w-full px-3 py-2" placeholder="genero" />
            </div>

            <div>
                <label class="block text-xs text-gray-600">Creado desde</label>
                <input type="date" name="created_from" value="{{ $filters['created_from'] ?? '' }}" class="border rounded w-full px-3 py-2" />
            </div>

            <div>
                <label class="block text-xs text-gray-600">Creado hasta</label>
                <input type="date" name="created_to" value="{{ $filters['created_to'] ?? '' }}" class="border rounded w-full px-3 py-2" />
            </div>

            <div class="md:col-span-6 flex gap-2">
                <button class="rounded bg-indigo-600 text-white px-4 py-2">Aplicar filtros</button>
                <a href="{{ route('clients.index') }}" class="rounded bg-gray-100 px-4 py-2">Limpiar</a>

                <a
                    href="{{ route('clients.export', array_filter(array_merge($filters, ['cursor' => null]))) }}"
                    class="rounded bg-gray-900 text-white px-4 py-2 ml-auto"
                >
                    Exportar TXT (JSON)
                </a>
            </div>

            {{-- Nota técnica --}}
            <div class="md:col-span-6 text-xs text-gray-500">
                Nota: Firestore filtra por igualdad/rango simple. Algunos combos (where + orderBy) pueden requerir índices compuestos en Firebase Console.
            </div>
        </form>

        {{-- Tabla --}}
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">Correo</th>
                        <th class="text-left p-3">Nombres</th>
                        <th class="text-left p-3">Apellidos</th>
                        <th class="text-left p-3">Created</th>
                        <th class="text-left p-3">País</th>
                        <th class="text-left p-3">UID</th>
                        <th class="text-left p-3">Plan</th>
                        <th class="text-left p-3">Género</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $r)
                        <tr class="border-t">
                            <td class="p-3">{{ $r['correo'] }}</td>
                            <td class="p-3">{{ $r['nombres'] }}</td>
                            <td class="p-3">{{ $r['apellidos'] }}</td>
                            <td class="p-3">{{ $r['created'] }}</td>
                            <td class="p-3">{{ $r['pais'] }}</td>
                            <td class="p-3 font-mono text-xs">{{ $r['uid'] }}</td>
                            <td class="p-3">{{ $r['planId'] }}</td>
                            <td class="p-3">{{ $r['genero'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-6 text-gray-500" colspan="8">No hay resultados para los filtros aplicados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación por cursor (Prev/Next) --}}
        <div class="flex items-center justify-between">
            <div class="text-xs text-gray-500">
                Mostrando {{ count($rows) }} resultados (por página)
            </div>

            <div class="flex gap-2">
                @php
                    $baseParams = array_filter($filters);
                @endphp

                {{-- Anterior --}}
                @if($prevCursor !== null)
                    <a
                        class="rounded bg-gray-100 px-4 py-2"
                        href="{{ route('clients.index', array_filter(array_merge($baseParams, ['cursor' => $prevCursor]))) }}"
                    >
                        ← Anterior
                    </a>
                @else
                    <span class="rounded bg-gray-50 px-4 py-2 text-gray-400">← Anterior</span>
                @endif

                {{-- Siguiente --}}
                @if($nextCursor)
                    <a
                        class="rounded bg-gray-100 px-4 py-2"
                        href="{{ route('clients.index', array_filter(array_merge($baseParams, ['cursor' => $nextCursor]))) }}"
                    >
                        Siguiente →
                    </a>
                @else
                    <span class="rounded bg-gray-50 px-4 py-2 text-gray-400">Siguiente →</span>
                @endif
            </div>
        </div>

        {{-- Ayuda: formato export --}}
        <div class="bg-white rounded shadow p-4 text-sm">
            <div class="font-semibold mb-2">Formato TXT exportado (listo para “Nuevo Newsletter”)</div>
            <pre class="bg-gray-50 p-3 rounded overflow-x-auto text-xs">[
  {"email":"user1@demo.com","name":"User 1"},
  {"email":"user2@demo.com","name":"User 2"}
]</pre>
        </div>
    </div>
</x-app-layout>
