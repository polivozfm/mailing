<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Users\UserRepository;
use App\Models\User;
use Illuminate\Support\Carbon;

final class EloquentUserRepository implements UserRepository
{
    public function findByFirebaseUid(string $uid): ?User
    {
        return User::query()
            ->where('firebase_uid', $uid)
            ->first();
    }

    public function upsertFromFirebase(string $uid, string $email, ?string $name, array $claims): User
    {
        $user = User::query()->where('firebase_uid', $uid)->first();

        if (!$user) {
            $user = new User();
            $user->firebase_uid = $uid;
        }

        $user->email = mb_strtolower(trim($email));
        $user->name = $name ? trim($name) : $user->name;
        $user->firebase_claims = $claims;
        $user->last_login_at = Carbon::now();

        // No activar usuarios automáticamente si se desea control manual:
        // $user->is_active = true;

        $user->save();

        return $user;
    }
}


