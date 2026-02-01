<?php

namespace App\Modules\User\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
//import UpdateEmail Domain 
use App\Modules\User\Domains\UpdateEmailDomain;

class UpdateEmailUseCase
{
    public function __construct(
        protected UpdateEmailDomain $updateEmailDomain,
    ) {}

    public function handle($userId,  $txtEmail): array
    {
        // Step 1 — Validate request
        $validator = Validator::make(
            [
                'txtEmail' => $txtEmail,
            ], [
                'txtEmail' => ['required','string','email:rfc,dns','max:255', Rule::unique('users', 'email')->ignore($userId), ],
            ],[
                'txtEmail.required' => 'Email address is required.',
                'txtEmail.email' => 'Please provide a valid email address.',
                'txtEmail.max' => 'Email address must not exceed 255 characters.',
                'txtEmail.unique' => 'This email address is already registered.',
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
        $result = $this->updateEmailDomain->execute($userId, $txtEmail);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
