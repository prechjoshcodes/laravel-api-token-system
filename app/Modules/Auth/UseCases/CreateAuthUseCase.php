<?php
namespace App\Modules\Auth\UseCases;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
//import The Domain Class
use App\Modules\Auth\Domains\CreateAuthDomain;

class CreateAuthUseCase
{
    public function __construct(protected CreateAuthDomain $createAuthDomain){}

    public function handle(int $userId, string $deviceUniqueId, string $deviceFingerprint): array
    {
        // Note: This route doesn't use the Authentication middleware 

        //Step 1 - Validate request
        $validator = Validator::make([
            'user_id' => $userId,
            'device_unique_id' => $deviceUniqueId,
            'device_fingerprint' => $deviceFingerprint,
        ], [
            'user_id' => ['required','integer', 'min:1',Rule::exists('users', 'id')],
            'device_unique_id' => ['required', 'string', 'max:255'],
            'device_fingerprint' => ['required', 'string', 'max:255'],
        ],[
            // Custom messages
            'user_id.required' => 'User ID is required.',
            'user_id.integer' => 'User ID must be an integer.',
            'user_id.min' => 'User ID must be at least 1.',
            'user_id.exists' => 'User does not exist.',

            'device_unique_id.required' => 'Device Unique ID is required.',
            'device_unique_id.string' => 'Device Unique ID must be a string.',
            'device_unique_id.max' => 'Device Unique ID cannot exceed 255 characters.',

            'device_fingerprint.required' => 'Device Fingerprint is required.',
            'device_fingerprint.string' => 'Device Fingerprint must be a string.',
            'device_fingerprint.max' => 'Device Fingerprint cannot exceed 255 characters.',
        ]);

        // Step 2 - Check validation
        if ($validator->fails()) {
            // Gather all errors into a single comma-separated message
            $allErrors = collect($validator->errors()->all())->implode(', ');
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => 422,
                'MESSAGE_CODE' => 'VALIDATION_FAILED',
                'MESSAGE' => $allErrors,
            ];
        }

        // Step 3 --- call the domain Class to create the auth session 
        try {
            return $this->createAuthDomain->execute($userId, $deviceUniqueId, $deviceFingerprint);
        } catch (\Throwable $e) {
            Log::error("Creating of session failed at UseCase(CreateAuthusecase) level Check ", ['user_id'=>$userId, 'error'=>$e->getMessage()]);
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => 500,
                'MESSAGE_CODE' => 'CREATING_AUTHENITICATION_FAILED',
                'MESSAGE' => app()->environment('production') 
                    ? 'Internal server error' 
                    : 'Something went wrong: ' . $e->getMessage(),
            ];
        }

        
    }
}
