<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar Template</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded">{{ implode(' ', $errors->all()) }}</div>
        @endif

        <form method="POST" action="{{ route('templates.update', $template) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm">Nombre</label>
                <input name="name" value="{{ $template->name }}" class="border rounded w-full px-3 py-2" required />
            </div>

            <div>
                <label class="block text-sm">HTML</label>
                <textarea name="html_raw" rows="18" class="border rounded w-full px-3 py-2 font-mono" required>{{ $template->html_raw }}</textarea>
            </div>

            <button class="rounded bg-indigo-600 text-white px-4 py-2">Actualizar</button>
        </form>

        <div class="bg-white rounded shadow p-4">
            <h3 class="font-semibold mb-2">Preview (sanitizado)</h3>
            <div class="prose max-w-none">
                {!! $template->html_sanitized !!}
            </div>
        </div>
    </div>
</x-app-layout>

