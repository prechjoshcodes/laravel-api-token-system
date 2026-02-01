<?php
namespace App\Modules\User\Domains;
use Illuminate\Support\Facades\Log;
//import User Repository
use App\Modules\User\Repositories\UserRepository;

class VerifyUserDomain
{
    public function __construct(
        protected UserRepository $userRepo
    ) {}

    public function execute(int $userId): array
    {
        // Step 1 - Check if user is an admin  
        $userIsAdmin = $this->userRepo->isAdmin($userId);

        if ($userIsAdmin) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '401',
                'MESSAGE_CODE' => 'NOT_A_USER',
                'MESSAGE' => 'This user is not an Admin.',
            ];
        }

        // Step 2 - Return Success  
        return [
            'SUCCESS' => true,
            'STATUS_CODE' => '200',
            'MESSAGE_CODE' => 'USER_VERIFY',
            'MESSAGE' => 'This user is an ordinary user. ',
        ];
    }
}
