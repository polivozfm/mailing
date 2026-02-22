<?php

namespace App\Application\Auth;

use App\Domain\Auth\FirebaseTokenVerifier;
use App\Domain\Auth\Exceptions\FirebaseUnavailableException;
use App\Domain\Auth\Exceptions\InvalidFirebaseTokenException;
use App\Domain\Users\UserRepository;
use App\Models\User;

final class LoginWithFirebaseIdToken
{
    public function __construct(
        private readonly FirebaseTokenVerifier $verifier,
        private readonly UserRepository $users
    ) {}

    /**
     * @throws InvalidFirebaseTokenException
     * @throws FirebaseUnavailableException
     */
    public function execute(string $idToken): User
    {
        $checkRevoked = (bool) config('firebase.verify_revoked', false);
        $verified = $this->verifier->verifyIdToken($idToken, $checkRevoked);

        if (!$verified->email) {
            throw new InvalidFirebaseTokenException('Token without email claim');
        }

        return $this->users->upsertFromFirebase(
            $verified->uid,
            $verified->email,
            $verified->name,
            $verified->claims
        );
    }
}

