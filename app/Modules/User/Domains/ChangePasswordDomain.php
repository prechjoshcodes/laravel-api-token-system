<?php
namespace App\Modules\User\Domains;
use Illuminate\Support\Facades\Log;
//import User Repository
use App\Modules\User\Repositories\UserRepository;

class ChangePasswordDomain
{
    public function __construct(
        protected UserRepository $userRepo
    ) {}

    public function execute($userID, $txtOldPassword,  $txtNewPassword): array
    {
       
             // Step 1 - Check user by Email
            $passwordIsChanged = $this->userRepo->updatePassword($userID, $txtOldPassword, $txtNewPassword);
            if(!$passwordIsChanged){
                 return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '401',
                        'MESSAGE_CODE' => 'CHANGE_PASSWORD_ERROR',
                        'MESSAGE' => 'Your old password is not correct or something must have occured, try again . ',
                    ];
            }


            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'CHANGE_PASSWORD_SUCCESSFULL',
                'MESSAGE' => 'You have successfully changed your password. ',
            ];
            
        
    }
}
