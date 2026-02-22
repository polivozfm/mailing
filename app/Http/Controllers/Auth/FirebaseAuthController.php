<?php

namespace App\Http\Controllers\Auth;

use App\Application\Auth\LoginWithFirebaseIdToken;
use App\Domain\Auth\Exceptions\FirebaseUnavailableException;
use App\Domain\Auth\Exceptions\InvalidFirebaseTokenException;
use App\Http\Controllers\Controller;
use App\Http\Requests\FirebaseLoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

final class FirebaseAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(FirebaseLoginRequest $request, LoginWithFirebaseIdToken $useCase)
    {
        try {
            $user = $useCase->execute($request->string('idToken'));

            Auth::login($user, true);
            $request->session()->regenerate();

            Log::info('auth_login_success', [
                'user_id' => $user->id,
                'firebase_uid' => $user->firebase_uid,
                'ip' => $request->ip(),
            ]);

            return response()->json(['success' => true, 'redirect' => route('dashboard')]);
        } catch (InvalidFirebaseTokenException $e) {
            Log::warning('auth_login_invalid_token', ['ip' => $request->ip()]);
            return response()->json(['success' => false, 'message' => 'Token inválido o expirado.'], 401);
        } catch (FirebaseUnavailableException $e) {
            return response()->json(['success' => false, 'message' => 'Servicio de autenticación no disponible. Intenta nuevamente.'], 503);
        } catch (\Throwable $e) {
            Log::error('auth_login_failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Error inesperado.'], 500);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}


