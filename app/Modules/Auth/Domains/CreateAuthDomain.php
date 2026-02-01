<?php
namespace App\Modules\Auth\Domains;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// import The Repository
use App\Modules\Auth\Repositories\SessionRepository;

class CreateAuthDomain
{
    public function __construct(protected SessionRepository $sessionRepo) {}





    public function execute(int $userId, string $deviceUniqueId, string $deviceFingerprint): array
    {
        // Step 1 ---  Generate token
        $rawToken = bin2hex(random_bytes(32)); // unhashed token

        // 2. Hash token for storage
        $hashedToken = hash_hmac('sha256', $rawToken, config('app.key') );

        $session = DB::transaction(function () use (
            $userId,
            $deviceUniqueId,
            $deviceFingerprint,
            $hashedToken
        ) {
            // 3. Deactivate all active token 
            $this->sessionRepo->deactivateAllSessions($userId);

            // 4. Re-Create session record
            return $this->sessionRepo->create([
                'user_id' => $userId,
                'token_hash' => $hashedToken,
                'device_unique_id' => $deviceUniqueId,
                'device_fingerprint' => $deviceFingerprint,
                'expires_at' => now()->addDays(config('session.auth_expiration_days')),
            ]);
        });

        // 5. Return unhashed token and encrypted user_id
        if(!$session){
            Log::info("Session not found during auth creation.", [
                'userId' => $userId,
                'deviceId' => $deviceUniqueId,
            ]);
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'CREATING_AUTHENITICATION_FAILED',
                'MESSAGE' => "An issue occured while trying to create authentication. ",
            ];
        }

        // 6. Return Successfull data 
        $encryptedUserId = Crypt::encryptString($userId);
        Log::info('Auth session created', [
            'user_id' => $userId,
            'device_unique_id' => $deviceUniqueId
        ]);
        return [
                'SUCCESS' => true,
                'STATUS_CODE' => 200,
                'MESSAGE_CODE' => 'CREATION_SUCCESSFULL',
                'MESSAGE' => "Authentication is created successfully.  ",
                'DATA' => [
                    'TOKEN' => $rawToken,
                    'SESSION_ID' => $encryptedUserId,
                ]
        ];
    }
}
