<?php

namespace App\Modules\User\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
//import CreateAdminDomain Domain 
use App\Modules\User\Domains\CreateAdminDomain;

class CreateAdminUseCase
{
    public function __construct(
        protected CreateAdminDomain $createAdminDomain,
    ) {}

    public function handle($userId, $txtEmail,  $txtPassword): array
    {
        // Step 1 — Validate request
        $validator = Validator::make(
            [
                'txtEmail' => $txtEmail,
                'txtPassword' => $txtPassword,
            ], [
               'txtEmail' => ['required','string','email:rfc,dns','max:255', Rule::unique('users', 'email'), ],
                'txtPassword' => [ 'required','string','min:8','max:64','regex:/[A-Z]/','regex:/[a-z]/','regex:/[0-9]/', ],
            ],[
                'txtEmail.required' => 'Email address is required.',
                'txtEmail.email' => 'Please provide a valid email address.',
                'txtEmail.max' => 'Email address must not exceed 255 characters.',
                'txtEmail.unique' => 'This email address is already registered.',

                'txtPassword.required' => 'Password is required.',
                'txtPassword.min' => 'Password must be at least 8 characters long.',
                'txtPassword.max' => 'Password must not exceed 64 characters.',
                'txtPassword.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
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
        $result = $this->createAdminDomain->execute($userId,  $txtEmail,  $txtPassword);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
