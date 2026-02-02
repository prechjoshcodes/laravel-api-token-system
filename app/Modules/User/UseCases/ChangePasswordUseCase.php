<?php

namespace App\Modules\User\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
//import ChangePassword Domain 
use App\Modules\User\Domains\ChangePasswordDomain;

class ChangePasswordUseCase
{
    public function __construct(
        protected ChangePasswordDomain $changePasswordDomain,
    ) {}

    public function handle($userId, $txtOldPassword,  $txtNewPassword): array
    {
        // Step 1 — Validate request
        $validator = Validator::make(
            [
                'txtOldPassword' => $txtOldPassword,
                'txtNewPassword' => $txtNewPassword,
            ], [
                'txtOldPassword' => [ 'required','string',],
                'txtNewPassword' => [ 'required','string','min:8','max:64','regex:/[A-Z]/','regex:/[a-z]/','regex:/[0-9]/', ],
            ],[
                'txtOldPassword.required' => 'Old Password is required.',

                'txtNewPassword.required' => 'New Password is required.',
                'txtNewPassword.min' => 'New Password must be at least 8 characters long.',
                'txtNewPassword.max' => 'New Password must not exceed 64 characters.',
                'txtNewPassword.regex' => 'New Password must contain at least one uppercase letter, one lowercase letter, and one number.',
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
        $result = $this->changePasswordDomain->execute($userId,  $txtOldPassword,  $txtNewPassword);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
