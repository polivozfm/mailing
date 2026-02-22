<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar Newsletter</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded">{{ implode(' ', $errors->all()) }}</div>
        @endif

        <form method="POST" action="{{ route('newsletters.update', $newsletter) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm">Template</label>
                <select name="template_id" class="border rounded w-full px-3 py-2" required>
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}" @selected($newsletter->template_id === $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm">Asunto</label>
                <input name="subject" value="{{ $newsletter->subject }}" class="border rounded w-full px-3 py-2" required />
            </div>

            <div>
                <label class="block text-sm">Fecha programada</label>
                <input type="datetime-local" name="date_send"
                       value="{{ $newsletter->date_send->format('Y-m-d\TH:i') }}"
                       class="border rounded w-full px-3 py-2" required />
            </div>

            <div>
                <label class="block text-sm">Destinatarios (JSON)</label>
                <textarea name="recipients_json" rows="10" class="border rounded w-full px-3 py-2 font-mono" required>{{ json_encode($newsletter->recipients, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) }}</textarea>
            </div>

            <button class="rounded bg-indigo-600 text-white px-4 py-2">Actualizar</button>
        </form>
    </div>
</x-app-layout>

