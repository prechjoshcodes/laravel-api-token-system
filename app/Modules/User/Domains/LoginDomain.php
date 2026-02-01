<?php
namespace App\Modules\User\Domains;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
//import User Repository
use App\Modules\User\Repositories\UserRepository;

class LoginDomain
{
    public function __construct(
        protected UserRepository $userRepo
    ) {}

    public function execute($email, $password): array
    {
       
             // Step 1 - Check user by Email
            $user = $this->userRepo->getByEmail($email);
            if(!$user){
                 return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '401',
                        'MESSAGE_CODE' => 'INVALID_CREDENTIALS',
                        'MESSAGE' => 'There is no account found.',
                        'DATA' => null,
                    ];
            }

            //Step 2 --- check password 
            if (!Hash::check($password, $user->password_hash)) {
                   return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '401',
                        'MESSAGE_CODE' => 'INVALID_CREDENTIALS',
                        'MESSAGE' => 'There is no account found.',
                        'DATA' => null,
                    ];
            }


            // Step 3 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'LOGIN_SUCCESSFULL',
                'MESSAGE' => 'You have successfully login. ',
                'DATA' => [
                    'USER_ID' => $user->id
                ],
            ];
            
        
    }
}
