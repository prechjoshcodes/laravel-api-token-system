<?php

namespace App\Modules\User\UseCases;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
//import login Domain 
use App\Modules\User\Domains\LoginDomain;
//import Externak Module UseCases
use App\Modules\Auth\UseCases\CreateAuthUseCase;

class LoginUseCase
{
    public function __construct(
        protected LoginDomain $loginDomain,
        protected CreateAuthUseCase $createUseCase
    ) {}

    public function handle(Request $request): array
    {
        // Step 1 — Validate request
        $validator = Validator::make(
            [
                'txtEmail' => $request->txtEmail,
                'txtPassword' => $request->txtPassword,
                'txtUniqueDeviceID' => $request->txtUniqueDeviceID,
                'txtDeviceFingerPrint' => $request->txtDeviceFingerPrint,
            ], [
                'txtEmail' => ['required','string','email:rfc' ],
                'txtPassword' => [ 'required','string', ],
                'txtUniqueDeviceID' => ['required', 'string', 'max:255'],
                'txtDeviceFingerPrint' => ['required', 'string', 'max:255'],

            ],[
                'txtEmail.required' => 'Email address is required.',
                'txtEmail.email' => 'Please provide a valid email address.',
                'txtPassword.required' => 'Password is required.',
                'txtUniqueDeviceID.required' => 'Unique device ID is required.',
                'txtDeviceFingerPrint.required' => 'Device fingerprint is required.',
            ]
        );

        // Step 2 — Handle validation failure
        if ($validator->fails()) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => 422,
                'MESSAGE_CODE' => 'VALIDATION_FAILED',
                'MESSAGE' => collect($validator->errors()->all())->implode(' '),
                'DATA' => null,
            ];
        }

        // Step 3 — Call domain class
        $result = $this->loginDomain->execute($request->txtEmail, $request->txtPassword);

        // Step 4 - Create Login Session if thrue 
        if ($result['SUCCESS']) {
            $sessionResult = $this->createUseCase->handle(
                $result['DATA']['USER_ID'],
                $request->txtUniqueDeviceID,
                $request->txtDeviceFingerPrint
            );

            if (!$sessionResult['SUCCESS']) {
                return [
                    'SUCCESS' => false,
                    'STATUS_CODE' => 500,
                    'MESSAGE_CODE' => 'SESSION_CREATION_FAILED',
                    'MESSAGE' => 'Unable to complete login at this time.',
                    'DATA' => null,
                ];
            }

            $result['DATA'] = [
                'TOKEN' => $sessionResult['DATA']['TOKEN'],
                'SESSION_ID' => $sessionResult['DATA']['SESSION_ID'],
            ];
        }
        
        return $result;
       
    }
}
