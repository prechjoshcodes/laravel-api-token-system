<?php
namespace App\Modules\User\Domains;
use Illuminate\Support\Facades\Log;
//import User Repository
use App\Modules\User\Repositories\UserRepository;

class UpdateEmailDomain
{
    public function __construct(
        protected UserRepository $userRepo
    ) {}

    public function execute($userID, $email): array
    {
       
             // Step 1 - Check user by Email
            $userIsUpdated = $this->userRepo->updateEmail($userID, $email);
            if(!$userIsUpdated){
                 Log::error("Update Email failed at Domain level, which is not suppose to be so.", [
                    'UserID' =>  $userID ?? null,
                    'Email' => $email ?? null,
                 ]);
                 return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '500',
                        'MESSAGE_CODE' => 'UPDATE_EMAIL_ERROR',
                        'MESSAGE' => 'The system was unable to update your email, try again later . ',
                    ];
            }


            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'UPDATE_EMAIL_SUCCESSFULL',
                'MESSAGE' => 'You have successfully updated your email. ',
            ];
            
        
    }
}
