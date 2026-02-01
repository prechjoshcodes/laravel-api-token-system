<?php
namespace App\Modules\Auth\Domains;
use Illuminate\Support\Facades\Log;
// import The Repository
use App\Modules\Auth\Repositories\SessionRepository;


class LogoutDomain
{
    public function __construct(protected SessionRepository $sessionRepo) {}

    public function execute(int $userId): array
    {
        // Step 1 - Deactivate all session 
        $isSessionRecordUpdated = $this->sessionRepo
            ->deactivateAllSessions($userId);

        if(!$isSessionRecordUpdated){
            Log::info("User attempted logout but had no active sessions.", ['user_id' => $userId]);
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'NO_ACTIVE_SESSION',
                'MESSAGE' => 'User had no active sessions, nothing to log out.',
            ];
        }
        // Step 2 - Return Success  
        return [
            'SUCCESS' => true,
            'STATUS_CODE' => '200',
            'MESSAGE_CODE' => 'LOGOUT_SUCCESS',
            'MESSAGE' => 'You have been logged out successfully',
        ];
       
    }


 
}
