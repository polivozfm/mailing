<?php

namespace App\Domain\Auth;

interface FirebaseTokenVerifier
{
    /**
     * @throws \App\Domain\Auth\Exceptions\InvalidFirebaseTokenException
     * @throws \App\Domain\Auth\Exceptions\FirebaseUnavailableException
     */
    public function verifyIdToken(string $idToken, bool $checkIfRevoked = false): FirebaseVerifiedToken;
}
