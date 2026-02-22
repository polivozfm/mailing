<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientsFilterRequest;
use App\Infrastructure\Firebase\FirestoreUsersGateway;
use Illuminate\Support\Facades\Log;

final class ClientsController extends Controller
{
    public function index(ClientsFilterRequest $request, FirestoreUsersGateway $gateway)
    {
        $filters = $request->filters();

        // Cursor (paginación tipo "Next/Prev" por cursor)
        $cursor = $request->query('cursor');

        // Si cambia filtro, resetea el “historial” de cursores
        $filterKey = 'clients_cursor_stack:' . md5(json_encode(array_filter($filters)));
        $stack = session()->get($filterKey, [null]);

        if ($cursor === null) {
            // primera página
            $stack = [null];
        } else {
            $pos = array_search($cursor, $stack, true);
            if ($pos === false) {
                $stack[] = $cursor; // navegación hacia adelante
            } else {
                // el usuario volvió a una página anterior (recorta stack)
                $stack = array_slice($stack, 0, $pos + 1);
            }
        }

        session()->put($filterKey, $stack);

        $prevCursor = null;
        if (count($stack) > 1) {
            $prevCursor = $stack[count($stack) - 2]; // puede ser null (primera)
        }

        $perPage = (int) config('clients.per_page', 25);

        $result = $gateway->listUsers($filters, $cursor, $perPage);

        return view('clients.index', [
            'rows' => $result['items'],
            'filters' => $filters,
            'nextCursor' => $result['nextCursor'],
            'prevCursor' => $prevCursor,
        ]);
    }

    /**
     * Exporta TXT plano cuyo contenido es un JSON listo para pegar en "Nuevo Newsletter":
     * [
     *   {"email":"...","name":"..."},
     *   ...
     * ]
     */
    public function export(ClientsFilterRequest $request, FirestoreUsersGateway $gateway)
    {
        $filters = $request->filters();

        $chunk = (int) config('clients.export_chunk', 500);
        $max = (int) config('clients.export_max', 50000);

        $filename = 'clients_recipients_' . now()->format('Ymd_His') . '.txt';

        Log::info('clients_export_started', ['filters' => array_filter($filters), 'max' => $max]);

        return response()->streamDownload(function () use ($gateway, $filters, $chunk, $max) {
            echo "[\n";

            $i = 0;
            foreach ($gateway->iterateRecipientsForExport($filters, $chunk, $max) as $recipient) {
                if ($i > 0) {
                    echo ",\n";
                }
                echo "  " . json_encode($recipient, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $i++;
            }

            echo "\n]\n";
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}

