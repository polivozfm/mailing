<?php

namespace App\Infrastructure\Firebase;

use App\Domain\Auth\FirebaseTokenVerifier;
use App\Domain\Auth\FirebaseVerifiedToken;
use App\Domain\Auth\Exceptions\FirebaseUnavailableException;
use App\Domain\Auth\Exceptions\InvalidFirebaseTokenException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;

final class KreaitFirebaseTokenVerifier implements FirebaseTokenVerifier
{
    public function verifyIdToken(string $idToken, bool $checkIfRevoked = false): FirebaseVerifiedToken
    {
        $ttl = (int) config('firebase.auth_cache_ttl_seconds', 300);
        $cacheKey = 'fb:verified:' . hash('sha256', $idToken);

        return Cache::remember($cacheKey, $ttl, function () use ($idToken, $checkIfRevoked) {
            try {
                $factory = (new Factory())
                    ->withProjectId(config('firebase.project_id'))
                    ->withServiceAccount(config('firebase.credentials'));

                $auth = $factory->createAuth();

                // verifyIdToken($token, $checkIfRevoked) -> throws on invalid/revoked
                $verified = $auth->verifyIdToken($idToken, $checkIfRevoked);

                $claims = $verified->claims()->all();
                $uid = (string) ($claims['sub'] ?? '');
                if ($uid === '') {
                    throw new InvalidFirebaseTokenException('Missing uid (sub) claim');
                }

                $email = isset($claims['email']) ? (string) $claims['email'] : null;
                $name  = isset($claims['name']) ? (string) $claims['name'] : null;

                return new FirebaseVerifiedToken($uid, $email, $name, $claims);
            } catch (FailedToVerifyToken $e) {
                Log::warning('firebase_token_invalid', [
                    'error' => $e->getMessage(),
                ]);
                throw new InvalidFirebaseTokenException('Invalid or expired Firebase token');
            } catch (\Throwable $e) {
                Log::error('firebase_unavailable', [
                    'error' => $e->getMessage(),
                    'type'  => get_class($e),
                ]);
                throw new FirebaseUnavailableException('Firebase verification unavailable');
            }
        });
    }
}

