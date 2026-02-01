<?php
namespace App\Modules\User\Domains;
use Illuminate\Support\Facades\Log;
//import User Repository
use App\Modules\User\Repositories\UserRepository;

class CreateAdminDomain
{
    public function __construct(
        protected UserRepository $userRepo
    ) {}

    public function execute($userID, $txtEmail,  $txtPassword): array
    {
       
             // Step 1 - Check user by Email
            $admin = $this->userRepo->createAdmin($userID, $txtEmail, $txtPassword);
            if(!$admin){
                 Log::error("Adding new admin failed at Domain level, which is not suppose to be so.", [
                    'UserID' =>  $userID ?? null,
                    'Email' => $txtEmail,
                 ]);
                 return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '500',
                        'MESSAGE_CODE' => 'CREATE_ADMIN_ERROR',
                        'MESSAGE' => 'The system was unable to create new admin, try again later . ',
                    ];
            }


            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'CREATE_ADMIN_SUCCESSFULL',
                'MESSAGE' => 'You have successfully created an admin. ',
            ];
            
        
    }
}
