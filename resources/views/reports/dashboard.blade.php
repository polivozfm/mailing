<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard</h2>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Emails enviados</div>
                <div class="text-2xl font-semibold">{{ (int)($totals->total_sent_emails ?? 0) }}</div>
            </div>
            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Emails fallidos</div>
                <div class="text-2xl font-semibold">{{ (int)($totals->total_failed_emails ?? 0) }}</div>
            </div>
            <div class="bg-white rounded shadow p-4">
                <div class="text-sm text-gray-500">Newsletters pendientes</div>
                <div class="text-2xl font-semibold">{{ (int)($totals->pending_newsletters ?? 0) }}</div>
            </div>
        </div>

        <div class="bg-white rounded shadow p-4">
            <h3 class="font-semibold mb-2">Últimos 14 días</h3>
            <canvas id="chartSent"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const rows = @json($series);
        const labels = rows.map(r => r.day);
        const sent = rows.map(r => r.sent_emails);
        const failed = rows.map(r => r.failed_emails);

        new Chart(document.getElementById('chartSent'), {
            type: 'line',
            data: {
                labels,
                datasets: [
                    { label: 'Enviados', data: sent },
                    { label: 'Fallidos', data: failed },
                ]
            }
        });
    </script>
</x-app-layout>

