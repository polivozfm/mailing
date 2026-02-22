<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Nuevo Template</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded">{{ implode(' ', $errors->all()) }}</div>
        @endif

        <form method="POST" action="{{ route('templates.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm">Nombre</label>
                <input name="name" class="border rounded w-full px-3 py-2" required />
            </div>

            <div>
                <label class="block text-sm">HTML</label>
                <textarea name="html_raw" rows="18" class="border rounded w-full px-3 py-2 font-mono" required></textarea>
                <p class="text-xs text-gray-500 mt-1">Se sanitiza en servidor (XSS-safe) antes de guardarse.</p>
            </div>

            <button class="rounded bg-indigo-600 text-white px-4 py-2">Guardar</button>
        </form>
    </div>
</x-app-layout>

