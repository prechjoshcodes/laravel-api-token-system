<?php

namespace App\Modules\Auth\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
//load UseCases 
use App\Modules\Auth\UseCases\LogoutUseCase;

class AuthController extends Controller
{

    public function logout(Request $request, LogoutUseCase $logoutUseCase)
    {
        // Step 1 - Authentication Middleware 
        // NOTE: To enter this logout route, the AuthenticationSession 
        // middleware already check for header authentication 

        // Step 2 --- Get user ID 
        $userId = $request->attributes->get('user_id');

        // Step 3 --- call the usecase that LogoutUser
        try {
            $result = $logoutUseCase->handle($userId);
        } catch (\Throwable $e) {
            Log::error("Logout faied at Authentication Controler level Check ", ['user_id'=>$userId, 'error'=>$e->getMessage()]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'LOGOUT_FAILED',
                'MESSAGE' => app()->environment('production') 
                    ? 'Internal server error' 
                    : 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }


        // Step 4 --- Get RESPONSE
        $statusCode = (int) $result['STATUS_CODE'];
        return response()->json([
            'SUCCESS' => $result['SUCCESS'],
            'STATUS_CODE' => $result['STATUS_CODE'],
            'MESSAGE_CODE' => $result['MESSAGE_CODE'],
            'MESSAGE' => $result['MESSAGE'],
        ], $statusCode); 

    }


}
