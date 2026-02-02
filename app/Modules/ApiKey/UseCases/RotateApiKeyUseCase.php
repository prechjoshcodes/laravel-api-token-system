<?php

namespace App\Modules\ApiKey\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
//import CreateApiKeyDomain Domain 
use App\Modules\ApiKey\Domains\RotateApiKeyDomain;
//import From another Module 
use App\Modules\User\UseCases\VerifyUserUseCase;

class RotateApiKeyUseCase
{
    public function __construct(
        protected RotateApiKeyDomain $rotateApiKeyDomain,
         protected VerifyUserUseCase $verifyUserUseCase,
    ) {}

    public function handle($userId, $apiKeyID): array
    {
        // Step 1 - Verify if user is a real user and not an Admin 
        $checkUserResult = $this->verifyUserUseCase->handle($userId) ;
        $isRegularUser = $checkUserResult['SUCCESS'];

        // Step 2 — Validate request
         $validator = Validator::make(
            [
                'apiKey' => $apiKeyID,
            ],
            [
                'apiKey' => ['required', 'string', 'size:64'], 
            ],
            [
                'apiKey.required' => 'API key is required.',
                'apiKey.size'     => 'API key must be 64 characters long.',
            ]
        );


        // Step 2 — Handle validation failure
        if ($validator->fails()) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => 422,
                'MESSAGE_CODE' => 'VALIDATION_FAILED',
                'MESSAGE' => collect($validator->errors()->all())->implode(' '),
                'DATA' => []
            ];
        }

        // Step 3 — Call domain class
        $result = $this->rotateApiKeyDomain->execute($userId,  $apiKeyID, $isRegularUser);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
