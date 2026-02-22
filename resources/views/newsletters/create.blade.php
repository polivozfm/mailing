<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Nueva Newsletter</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded">{{ implode(' ', $errors->all()) }}</div>
        @endif

        <form method="POST" action="{{ route('newsletters.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm">Template</label>
                <select name="template_id" class="border rounded w-full px-3 py-2" required>
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm">Asunto</label>
                <input name="subject" class="border rounded w-full px-3 py-2" required />
            </div>

            <div>
                <label class="block text-sm">Fecha programada (date_send)</label>
                <input type="datetime-local" name="date_send" class="border rounded w-full px-3 py-2" required />
            </div>

            <div>
                <label class="block text-sm">Destinatarios (JSON)</label>
                <textarea name="recipients_json" rows="10" class="border rounded w-full px-3 py-2 font-mono" required>[
  {"email":"user1@demo.com","name":"User 1"},
  {"email":"user2@demo.com","name":"User 2"}
]</textarea>
                <p class="text-xs text-gray-500 mt-1">Formato: array de objetos con email y name opcional.</p>
            </div>

            <button class="rounded bg-indigo-600 text-white px-4 py-2">Guardar</button>
        </form>
    </div>
</x-app-layout>

