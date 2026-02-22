<?php

namespace App\Domain\Auth;

final class FirebaseVerifiedToken
{
    public function __construct(
        public readonly string $uid,
        public readonly ?string $email,
        public readonly ?string $name,
        public readonly array $claims
    ) {}
}
