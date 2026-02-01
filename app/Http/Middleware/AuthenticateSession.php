<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use App\Modules\Auth\UseCases\VerifyUseCase;

class AuthenticateSession
{
    public function __construct(
        protected VerifyUseCase $verifyUseCase
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        // 1. --- Get Auth data from Headers
        $encryptedSessionId = $request->header('X_SESSION_ID');
        $token   = $request->header('X_TOKEN');
        $deviceId = $request->header('X_DEVICE_ID');

        if (!$encryptedSessionId || !$token || !$deviceId) {
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 401,
                'MESSAGE_CODE' => 'MISSING_AUTH_HEADERS',
                'MESSAGE' => app()->environment('production')
                    ? 'Unauthorized'
                    : 'Required authentication headers are missing',
            ], 401);
        }

        try {
            $userId = Crypt::decryptString($encryptedSessionId);
        } catch (\Throwable $e) {
            Log::warning("Session decryption failed", [
                'endpoint' => $request->path(),
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 401,
                'MESSAGE_CODE' => 'INVALID_SESSION_ID',
                'MESSAGE' => app()->environment('production')
                    ? 'Unauthorized'
                    : 'Session ID cannot be decrypted',
            ], 401);
        }

        try {
            $result = $this->verifyUseCase->handle(
                userId: $userId,
                token: $token,
                deviceId: $deviceId
            );
        } catch (\Throwable $e) {
            Log::error("Authentication verification failed", [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'AUTHENTICATION_FAILED',
                'MESSAGE' => 'Internal authentication error',
            ], 500);
        }

        if (!$result['SUCCESS']) {
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => $result['STATUS_CODE'],
                'MESSAGE_CODE' => $result['MESSAGE_CODE'],
                'MESSAGE' => app()->environment('production')
                    ? 'Unauthorized'
                    : $result['MESSAGE'],
            ], (int) $result['STATUS_CODE']);
        }

        // ✅ Attach user ID for controllers
        $request->attributes->set('user_id', $userId);

        return $next($request);
    }
}
