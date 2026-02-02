<?php

namespace App\Modules\ApiKey\UseCases;

//import CreateApiKeyDomain Domain 
use App\Modules\ApiKey\Domains\ViewUserApiKeysDomain;
//import From another Module 
use App\Modules\User\UseCases\VerifyUserUseCase;

class ViewUserApiKeysUseCase
{
    public function __construct(
        protected ViewUserApiKeysDomain $viewUserApiKeysDomain,
         protected VerifyUserUseCase $verifyUserUseCase,
    ) {}

    public function handle($userId, int $perPage = 20): array
    {
        // Step 1 - Verify if user is a real user and not an Admin 
        $checkUserResult = $this->verifyUserUseCase->handle($userId) ;
        if(!$checkUserResult['SUCCESS']){
             return [
                'SUCCESS' => false,
                'STATUS_CODE' => 403,
                'MESSAGE_CODE' => 'FORBIDDEN',
                'MESSAGE' => "This account is not allowed to view API keys.",
                'DATA' => []
            ];
        }

        // Step 2 — Call domain class
        $result = $this->viewUserApiKeysDomain->execute($userId, $perPage);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
