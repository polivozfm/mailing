<?php

declare(strict_types=1);

namespace App\Infrastructure\Firebase;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Cloud\Core\Timestamp;
use Google\Cloud\Firestore\DocumentSnapshot;
use Google\Cloud\Firestore\FirestoreClient;
use Illuminate\Support\Facades\Log;

final class FirestoreUsersGateway
{
    private FirestoreClient $firestore;

    public function __construct()
    {
        $projectId = (string) config('firebase.project_id');
        $credPath  = (string) config('firebase.credentials');

        if ($projectId === '' || $credPath === '' || !is_file($credPath)) {
            throw new \RuntimeException('Firestore not configured: missing FIREBASE_PROJECT_ID or FIREBASE_CREDENTIALS');
        }

        $json = json_decode(file_get_contents($credPath), true, 512, JSON_THROW_ON_ERROR);

        // Scope recomendado para Firestore
        $scopes = ['https://www.googleapis.com/auth/datastore'];
        $creds  = new ServiceAccountCredentials($scopes, $json);

        // Clave: forzar REST para evitar el camino gRPC (donde ocurre la recursión)
        $this->firestore = new FirestoreClient([
            'projectId'   => $projectId,
            'credentials' => $creds,
            'transport'   => 'rest',  // <-- evita gRPC si está disponible
            'logger'      => false,   // <-- desactiva logging interno del SDK (reduce loops)
        ]);
    }

    /**
     * @return array{items: array<int,array>, nextCursor: ?string}
     */
    public function listUsers(array $filters, ?string $cursorDocId, int $limit): array
    {
        $collection = (string) config('clients.firestore_collection', 'users');
        $ref = $this->firestore->collection($collection);

        $query = $ref;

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
            $query = $query->where('uid', '=', (string) $filters['uid']);
        }
        if (!empty($filters['correo'])) {
            $query = $query->where('correo', '=', mb_strtolower(trim((string) $filters['correo'])));
        }

        if (!empty($filters['created_from'])) {
            $query = $query->where('created', '>=', new Timestamp(new \DateTimeImmutable($filters['created_from'])));
        }
        if (!empty($filters['created_to'])) {
            $to = (new \DateTimeImmutable($filters['created_to']))->setTime(23, 59, 59);
            $query = $query->where('created', '<=', new Timestamp($to));
        }

        $query = $query->orderBy('created', 'DESC')->limit($limit);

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
     * @return \Generator<int, array{email:string,name:string}>
     */
    public function iterateRecipientsForExport(array $filters, int $chunkSize, int $max): \Generator
    {
        $cursor = null;
        $exported = 0;

        while (true) {
            $page = $this->listUsers($filters, $cursor, $chunkSize);
            $items = $page['items'];

            if (!$items) break;

            foreach ($items as $row) {
                if ($exported >= $max) return;

                $email = $row['correo'] ? mb_strtolower(trim((string) $row['correo'])) : '';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) continue;

                $fullName = trim(trim((string)($row['nombres'] ?? '')).' '.trim((string)($row['apellidos'] ?? '')));
                $name = $fullName !== '' ? $fullName : $email;

                $exported++;

                yield ['email' => $email, 'name' => $name];
            }

            $cursor = $page['nextCursor'];
            if (!$cursor) break;
        }
    }

    private function normalizeCreated(mixed $value): ?string
    {
        if ($value instanceof Timestamp) {
            return $value->get()->format('Y-m-d H:i:s');
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }
        if (is_numeric($value)) {
            return date('Y-m-d H:i:s', (int) $value);
        }
        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }
        return null;
    }
}
