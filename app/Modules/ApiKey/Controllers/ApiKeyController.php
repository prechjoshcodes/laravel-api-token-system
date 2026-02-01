<?php

namespace App\Modules\ApiKey\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
//load UseCases 
use App\Modules\ApiKey\UseCases\CreateApiKeyUseCase;
use App\Modules\ApiKey\UseCases\AssignPermissionUseCase;
use App\Modules\ApiKey\UseCases\CheckApiKeyUseCase;
use App\Modules\ApiKey\UseCases\RevokeApiKeyUseCase;
use App\Modules\ApiKey\UseCases\RotateApiKeyUseCase;
use App\Modules\ApiKey\UseCases\ViewAllApiKeysUseCase;
use App\Modules\ApiKey\UseCases\ViewUserApiKeysUseCase;

class ApiKeyController extends Controller
{

    public function createApiKey(Request $request, CreateApiKeyUseCase $createApiKeyUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to UseCase
        try {
            $result = $createApiKeyUseCase->handle($userId, $request->txtName,  $request->setsPermision);
        } catch (\Throwable $e) {
            Log::error("Creation of ApiKey failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'ip' => $request->ip(),
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'API_KEY_CREATION_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
                'DATA' => []
            ], 500);
        }

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
            'DATA' => $result['DATA'],
        ], $statusCode); 
    }

    public function viewUserApiKeys(Request $request, ViewUserApiKeysUseCase $viewUserApiKeysUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to UseCase
        try {
            $result = $viewUserApiKeysUseCase->handle($userId);
        } catch (\Throwable $e) {
            Log::error("Failed to fetch user API keys at controller level.", [
                'user_id' => $userId,
                'route' => 'GET /api-keys/user',
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'VIEW_API_KEY_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
                'DATA' => []
            ], 500);
        }

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
            'DATA' => $result['DATA'],
        ], $statusCode); 
    }

    public function viewAllApiKeys(Request $request, ViewAllApiKeysUseCase $viewAllApiKeysUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 - Authorize Admin Middleware 
        // NOTE: To enter this route, the AuthorizeAdmin 
        // middleware already check for header authentication 

        // Step 3 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 4 - Send the request to UseCase
        try {
            $result = $viewAllApiKeysUseCase->handle();
        } catch (\Throwable $e) {
            Log::error("Failed to fetch all API keys at controller level.", [
                'user_id' => $userId,
                'route' => 'GET /api-keys',
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'VIEW_LL_API_KEY_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
                'DATA' => []
            ], 500);
        }

         // Step 5 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
            'DATA' => $result['DATA'],
        ], $statusCode); 
    }

    public function revokeApiKey(Request $request, $apiKeyID, RevokeApiKeyUseCase $revokeApiKeyUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to UseCase
        try {
            $result = $revokeApiKeyUseCase->handle($userId, $apiKeyID);
        } catch (\Throwable $e) {
            Log::error("Revoking of an ApiKey failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'api_key_id' => $apiKeyID,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'REVOKE_API_KEY_FAILED',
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

    public function rotateApiKey(Request $request, $apiKeyID, RotateApiKeyUseCase $rotateApiKeyUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to UseCase
        try {
            $result = $rotateApiKeyUseCase->handle($userId, $apiKeyID);
        } catch (\Throwable $e) {
            Log::error("Rotation of an ApiKey failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'api_key_id' => $apiKeyID,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'ROTATE_API_KEY_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
                'DATA' => []
            ], 500);
        }

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
            'DATA' => $result['DATA']
        ], $statusCode); 
    }

    public function assignPermissions(Request $request, $apiKeyID, AssignPermissionUseCase $assignPermissionUseCase)
    {
         // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        //step 3 - Send the request to UseCase
        try {
            $result = $assignPermissionUseCase->handle($userId, $apiKeyID, $request->setsPermision);
        } catch (\Throwable $e) {
            Log::error("Assigning of permission to an ApiKey failed at controller level.", [
                'user_id' =>  $userId ?? null,
                'api_key_id' => $apiKeyID,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'ASSIGN_PERMISSION_FAILED',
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


    public function checkApiKey(Request $request, CheckApiKeyUseCase $checkApiKeyUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this route, the AuthenticationSession 
        // middleware already check for header authentication 


        //step 3 - Send the request to UseCase
        try {
            $result = $checkApiKeyUseCase->handle($request->txtApiKey);
        } catch (\Throwable $e) {
            Log::error("Creation of ApiKey failed at controller level.", [
                'ip' => $request->ip(),
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'GET_API_KEY_FAILED',
                'MESSAGE' => 'An unexpected error occurred. Please try again later. ',
                'DATA' => []
            ], 500);
        }

         // Step 4 --- GET & Return HTTP RESPONSE 
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
            'DATA' => $result['DATA'],
        ], $statusCode); 
    }

}
