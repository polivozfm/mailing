<?php

namespace App\Infrastructure\Firebase;

use Google\Cloud\Core\Timestamp;
use Google\Cloud\Firestore\DocumentSnapshot;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;

final class FirestoreUsersGateway
{
    private \Google\Cloud\Firestore\FirestoreClient $db;

    public function __construct()
    {
        $factory = (new Factory())
            ->withProjectId(config('firebase.project_id'))
            ->withServiceAccount(config('firebase.credentials'));

        // Firestore bridge (requires google/cloud-firestore)
        $firestore = $factory->createFirestore();
        $this->db = $firestore->database();
    }

    /**
     * Lista documentos de la colección users con paginación por cursor.
     *
     * @param array $filters
     * @param string|null $cursorDocId Document ID para startAfter
     * @param int $limit
     * @return array{items: array<int,array>, nextCursor: ?string}
     */
    public function listUsers(array $filters, ?string $cursorDocId, int $limit): array
    {
        $collection = config('clients.firestore_collection', 'users');
        $ref = $this->db->collection($collection);

        $query = $ref;

        // Filtros (solo equality/range simple). En Firestore, algunos combos requieren índice compuesto.
        if (!empty($filters['planId'])) {
            $query = $query->where('planId', '=', (string) $filters['planId']);
        }
        if (!empty($filters['pais'])) {
            $query = $query->where('pais', '=', (string) $filters['pais']);
        }
        if (!empty($filters['genero'])) {
            $query = $query->where('genero', '=', (string) $filters['genero']);
        }
        if (!empty($filters['uid'])) {
            // Muchas veces uid es campo; si en tu caso es documentId, usa document($uid)
            $query = $query->where('uid', '=', (string) $filters['uid']);
        }
        if (!empty($filters['correo'])) {
            $query = $query->where('correo', '=', mb_strtolower(trim((string) $filters['correo'])));
        }

        // Rango por created (si created es Timestamp en Firestore)
        if (!empty($filters['created_from'])) {
            $query = $query->where('created', '>=', new Timestamp(new \DateTimeImmutable($filters['created_from'])));
        }
        if (!empty($filters['created_to'])) {
            // incluir el día completo si viene solo fecha
            $to = new \DateTimeImmutable($filters['created_to']);
            $to = $to->setTime(23, 59, 59);
            $query = $query->where('created', '<=', new Timestamp($to));
        }

        // Orden + limit
        $query = $query->orderBy('created', 'DESC')->limit($limit);

        // Cursor (startAfter con snapshot)
        if ($cursorDocId) {
            $cursorSnap = $ref->document($cursorDocId)->snapshot();
            if ($cursorSnap->exists()) {
                $query = $query->startAfter($cursorSnap);
            }
        }

        $documents = $query->documents();

        $items = [];
        $lastDocId = null;

        foreach ($documents as $doc) {
            /** @var DocumentSnapshot $doc */
            $data = $doc->data();
            $lastDocId = $doc->id();

            $items[] = [
                '__doc_id' => $doc->id(),

                'correo' => $data['correo'] ?? null,
                'nombres' => $data['nombres'] ?? null,
                'apellidos' => $data['apellidos'] ?? null,
                'created' => $this->normalizeCreated($data['created'] ?? null),
                'pais' => $data['pais'] ?? null,
                'uid' => $data['uid'] ?? null,
                'planId' => $data['planId'] ?? null,
                'genero' => $data['genero'] ?? null,
            ];
        }

        $nextCursor = (count($items) === $limit) ? $lastDocId : null;

        Log::info('clients_firestore_list', [
            'count' => count($items),
            'next_cursor' => $nextCursor,
            'filters' => array_filter($filters),
        ]);

        return ['items' => $items, 'nextCursor' => $nextCursor];
    }

    /**
     * Itera TODOS los usuarios que cumplan filtros, por chunks (para export).
     *
     * @return \Generator<int, array{email:string,name:string}>
     */
    public function iterateRecipientsForExport(array $filters, int $chunkSize, int $max): \Generator
    {
        $cursor = null;
        $exported = 0;

        while (true) {
            $page = $this->listUsers($filters, $cursor, $chunkSize);
            $items = $page['items'];

            if (!$items) {
                break;
            }

            foreach ($items as $row) {
                if ($exported >= $max) {
                    return;
                }

                $email = $row['correo'] ? mb_strtolower(trim((string) $row['correo'])) : '';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                $fullName = trim(
                    trim((string)($row['nombres'] ?? '')) . ' ' . trim((string)($row['apellidos'] ?? ''))
                );
                $name = $fullName !== '' ? $fullName : $email;

                $exported++;

                yield [
                    'email' => $email,
                    'name' => $name,
                ];
            }

            $cursor = $page['nextCursor'];
            if (!$cursor) {
                break;
            }
        }
    }

    private function normalizeCreated(mixed $value): ?string
    {
        if ($value instanceof Timestamp) {
            $dt = $value->get();
            return $dt->format('Y-m-d H:i:s');
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if (is_numeric($value)) {
            return date('Y-m-d H:i:s', (int) $value);
        }

        if (is_string($value) && trim($value) !== '') {
            // si ya viene ISO/string
            return trim($value);
        }

        return null;
    }
}
