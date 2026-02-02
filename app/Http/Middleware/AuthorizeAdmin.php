<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
// import Use case
use App\Modules\User\UseCases\VerifyAdminUseCase;
class AuthorizeAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
      public function __construct(
        protected VerifyAdminUseCase $verifyAdminUseCase
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Step 1 --- Passed Authentication Middleware 
        // NOTE: To use this Middleware, the AuthenticationSession 
        // is needed. 

        // Step 2 --- Get the authenticated user ID from the request
        $userId = $request->attributes->get('user_id');

        // Step 3 --- check if Empty, for sfty
        if (!$userId) {
             Log::warning("The user ID wan't found. ", [
                'endpoint' => $request->path(),
                'ip' => $request->ip(),
                'environment' => app()->environment(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 401,
                'MESSAGE_CODE' => 'NO_USER_AUTH',
                'MESSAGE' => 'User ID missing from request. Authentication might have failed.',
            ], 401);
        }

        // Step 4. --- Call the UseCase that VerifyAdminAuthorization 
        try {
            $result = $this->verifyAdminUseCase->handle(userId: $userId,);
        } catch (\Throwable $e) {
             Log::error("Authorization of Admin failed at Middleware level Check. ", [
                'user_id'=> $userId,
                'endpoint' => $request->path(),
                'ip' => $request->ip(),
                'environment' => app()->environment(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'AUTHIRIZATION_FAILED',
                'MESSAGE' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }

         // Step 5 --- Get the response from the verifyAuthentication UseCase
        $statusCode = (int) $result['STATUS_CODE'];
        if (!$result['SUCCESS']) {
             Log::warning("Unauthorized admin access attempt. ", [
                'user_id'=> $userId,
                'endpoint' => $request->path(),
                'ip' => $request->ip(),
                'environment' => app()->environment(),
            ]);
            return response()->json([
                'SUCCESS' => false,
                'STATUS_CODE' => $result['STATUS_CODE'],
                'MESSAGE_CODE' => $result['MESSAGE_CODE'],
                'MESSAGE' => app()->environment('production') ? 'Unable to detect if you are an Administartor.' : $result['MESSAGE'],
            ], $statusCode);
        }

        return $next($request);
    }
}
