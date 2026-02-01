<?php
namespace App\Modules\User\Domains;
use Illuminate\Support\Facades\Log;
//import User Repository
use App\Modules\User\Repositories\UserRepository;

class RegisterDomain
{
    public function __construct(
        protected UserRepository $userRepo
    ) {}

    public function execute($email, $password): array
    {
        // Step 1 - create new user - sending email and password 
        $this->userRepo->registerUser($email, $password);

        // Step 2 - Return Success  
        return [
            'SUCCESS' => true,
            'STATUS_CODE' => '200',
            'MESSAGE_CODE' => 'REGISTRATION_SUCCESSFULL',
            'MESSAGE' => 'You have successfully been registered. ',
        ];
    }
}
