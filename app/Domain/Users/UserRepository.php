<?php

namespace App\Domain\Users;

use App\Models\User;

interface UserRepository
{
    public function findByFirebaseUid(string $uid): ?User;

    public function upsertFromFirebase(
        string $uid,
        string $email,
        ?string $name,
        array $claims
    ): User;
}
