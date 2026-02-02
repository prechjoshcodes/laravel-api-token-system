<?php

namespace App\Modules\ApiKey\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
//import CreateApiKeyDomain Domain 
use App\Modules\ApiKey\Domains\CreateApiKeyDomain;
//import From another Module 
use App\Modules\User\UseCases\VerifyUserUseCase;

class CreateApiKeyUseCase
{
    public function __construct(
        protected CreateApiKeyDomain $createApiKeyDomain,
         protected VerifyUserUseCase $verifyUserUseCase,
    ) {}

    public function handle($userId, $txtName,  $setsPermision): array
    {
        // Step 1 - Verify if user is a real user and not an Admin 
        $checkUserResult = $this->verifyUserUseCase->handle($userId) ;
        if(!$checkUserResult['SUCCESS']){
             return [
                'SUCCESS' => false,
                'STATUS_CODE' => 403,
                'MESSAGE_CODE' => 'FORBIDDEN',
                'MESSAGE' => "This account is not allowed to create an API Key",
                'DATA' => []
            ];
        }

        // Step 2 — Validate request
       $validator = Validator::make(
            [
                'txtName' => $txtName,
                'setsPermision' => $setsPermision,
            ],
            [
                'txtName' => [ 'required','string','min:3', 'max:100',],
                'setsPermision' => ['required', 'array', 'min:1', ],
                'setsPermision.*' => ['string', Rule::in([ 'read','write','delete','rotate', ]),],
            ],
            [
                'txtName.required' => 'API key name is required.',
                'txtName.string'   => 'API key name must be a valid string.',
                'txtName.min'      => 'API key name must be at least 3 characters.',
                'txtName.max'      => 'API key name must not exceed 100 characters.',

                'setsPermision.required' => 'At least one permission must be provided.',
                'setsPermision.array'    => 'Permissions must be an array.',
                'setsPermision.min'      => 'At least one permission is required.',
                'setsPermision.*.in'     => 'One or more permissions are invalid.',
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
        $result = $this->createApiKeyDomain->execute($userId,  $txtName,  $setsPermision);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
