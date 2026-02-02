<?php

namespace App\Modules\User\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
//load UseCases 
use App\Modules\User\UseCases\RegisterUseCase;
use App\Modules\User\UseCases\LoginUseCase;
use App\Modules\User\UseCases\UpdateEmailUseCase;
use App\Modules\User\UseCases\ChangePasswordUseCase;
use App\Modules\User\UseCases\CreateAdminUseCase;

class UserController extends Controller
{
    public function register(Request $request, RegisterUseCase $registerUseCase){
        //No middleware, request starts here 
        // Step 1 --- call the usecase that registerUser
        
        try {
            $result = $registerUseCase->handle($request);
        } catch (\Throwable $e) {
            Log::error("Registration failed at controller level.", [
                'email' => $request->txtEmail ?? null,
                'ip' => $request->ip(),
                'exception' => get_class($e),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'REGISTRATION_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later.',
            ], 500);
        }

         // Step 2 ---  RESPONSE
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
        ], $statusCode); 

    }

    public function login(Request $request, LoginUseCase $loginUseCase){
       //No middleware, request starts here 
        // Step 1 --- call the usecase that login user
        try {
            $result = $loginUseCase->handle($request);
        } catch (\Throwable $e) {
            Log::error("Login failed at controller level.", [
                'email' => $request->txtEmail ?? null,
                'device_unique_id' => $request->txtUniqueDeviceID ?? null,
                'device_fingerprint' => $request->txtDeviceFingerPrint ?? null,
                'ip' => $request->ip(),
                'exception' => get_class($e),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'LOGIN_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
                'DATA' => null,
            ], 500);
        }

         // Step 2 ---  RESPONSE
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
            'DATA' => $result['DATA'],
        ], $statusCode); 
    }

    public function updateEmail(Request $request, UpdateEmailUseCase $updateEmailUseCase){
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to the Update Email UseCase
        try {
            $result = $updateEmailUseCase->handle($userId, $request->input('txtEmail'));
        } catch (\Throwable $e) {
            Log::error("Update Email failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'email' => $request->txtEmail ?? null,
                'ip' => $request->ip(),
                'exception' => get_class($e),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'UPDATE_EMAIL_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
            ], 500);
        }

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
        ], $statusCode); 
    }

    public function changePassword(Request $request, ChangePasswordUseCase $changePasswordUseCase){
         // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to the Change Passsword UseCase
        try {
            $result = $changePasswordUseCase->handle($userId, $request->input('txtOldPassword'), $request->input('txtNewPassword'));
        } catch (\Throwable $e) {
            Log::error("Change Password failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'ip' => $request->ip(),
                'exception' => get_class($e),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'CHANGE_PASSWORD_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
            ], 500);
        }

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
        ], $statusCode); 
    }

    public function createAdmin(Request $request, CreateAdminUseCase $createAdminUseCase){
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 - Authorize Admin Middleware 
        // NOTE: To enter this route, the AuthorizeAdmin 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to the Change Passsword UseCase
        try {
            $result = $createAdminUseCase->handle($userId,  $request->input('txtEmail'),   $request->input('txtPassword'));
        } catch (\Throwable $e) {
            Log::error("Creation of Admin account failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'ip' => $request->ip(),
                'exception' => get_class($e),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'ADMIN_CREATION_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
            ], 500);
        }
        

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
        ], $statusCode); 
    }

}
