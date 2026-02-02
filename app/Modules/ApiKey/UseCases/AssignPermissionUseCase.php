<?php

namespace App\Modules\ApiKey\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
//import CreateApiKeyDomain Domain 
use App\Modules\ApiKey\Domains\AssignPermissionDomain;
//import From another Module 
use App\Modules\User\UseCases\VerifyUserUseCase;

class AssignPermissionUseCase
{
    public function __construct(
        protected AssignPermissionDomain $assignPermissionDomain,
         protected VerifyUserUseCase $verifyUserUseCase,
    ) {}

    public function handle($userId, $apiKeyID, $setsPermision): array
    {
        // Step 1 - Verify if user is a real user and not an Admin 
        $checkUserResult = $this->verifyUserUseCase->handle($userId) ;
        $isRegularUser = $checkUserResult['SUCCESS'];

        // Step 2 — Validate request
       $validator = Validator::make(
            [
                'apiKeyID' => $apiKeyID,
                'setsPermision' => $setsPermision,
            ],
            [
                'apiKeyID' => ['required', 'string', 'size:64'], 
                'setsPermision' => ['required', 'array', 'min:1', ],
                'setsPermision.*' => ['string', Rule::in([ 'read','write','delete','rotate', ]),],
            ],
            [
                'apiKeyID.required' => 'API key is required.',
                'apiKeyID.size'     => 'API key must be 64 characters long.',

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
            ];
        }

        // Step 3 — Call domain class
        $result = $this->assignPermissionDomain->execute($userId,  $apiKeyID, $setsPermision, $isRegularUser);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
