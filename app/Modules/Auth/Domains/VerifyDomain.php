<?php
namespace App\Modules\Auth\Domains;
use Illuminate\Support\Facades\Log;
//import Session Repository
use App\Modules\Auth\Repositories\SessionRepository;

class VerifyDomain
{
    public function __construct(
        protected SessionRepository $sessionRepo
    ) {}

    public function execute(int $userId, string $token, string $deviceId): array
    {
        // Step 1 - Check for active session  
        $session = $this->sessionRepo
            ->findActiveByUserDevice($userId, $deviceId);

        if (! $session) {
            Log::info("Session not found during auth verirfication.", [
                'userId' => $userId,
                'deviceId' => $deviceId,
            ]);
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '401',
                'MESSAGE_CODE' => 'INVALID_SESSION',
                'MESSAGE' => 'Session search by user ID and device ID was not found.',
            ];
        }

        // Step 2 - Check for valid token  
        $incomingHashed = hash_hmac('sha256', $token, config('app.key'));
        if (!hash_equals($session->token_hash, $incomingHashed)) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '403',
                'MESSAGE_CODE' => 'WRONG_TOKEN',
                'MESSAGE' => 'The token sent is not correct.',
            ];
        }

        // Step 3 - Check for expired session in DB  
        if ($session->expires_at->isPast()) {
            $this->sessionRepo->deactivateSession($session);
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '403',
                'MESSAGE_CODE' => 'SESSION_EXPIRED',
                'MESSAGE' => 'This session has expired.',
            ];
        }

        // Step 4 - Return Success  
        return [
            'SUCCESS' => true,
            'STATUS_CODE' => '200',
            'MESSAGE_CODE' => 'AUTH_OK',
            'MESSAGE' => 'This user is successfully authenticated. ',
        ];
    }
}
