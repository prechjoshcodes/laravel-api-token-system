<?php
namespace App\Modules\ApiKey\Domain;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class RotateApiKeyDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($userId,  $apiKeyID, $isRegularUser): array
    {
       
            $apiKey = $this->apiKeyRepo->findById($apiKeyID);
            if (!$apiKey) {
                return [
                    'SUCCESS' => false,
                    'STATUS_CODE' => '404',
                    'MESSAGE_CODE' => 'API_KEY_NOT_FOUND',
                    'MESSAGE' => 'You try rotating an empty API Key.',
                    'DATA' => []
                ];
            }
            if ($isRegularUser && $apiKey->user_id !== $userId) {
                return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '403',
                        'MESSAGE_CODE' => 'UNAUTHORIZED',
                        'MESSAGE' => 'You are not allowed to rotate this API Key.',
                        'DATA' => []
                    ];
            }

            if ($apiKey->is_revoked) {
                return [
                    'SUCCESS' => false,
                    'STATUS_CODE' => 409,
                    'MESSAGE_CODE' => 'API_KEY_REVOKED',
                    'MESSAGE' => 'Revoked API keys cannot be rotated.',
                    'DATA' => []
                ];
            }

            $apiKey = $this->apiKeyRepo->rotate($apiKeyID);
            
            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'ROTATE_API_KEY_SUCCESS',
                'MESSAGE' => 'API key rotated successfully.',
                'DATA' => [
                    'API_KEY' => $apiKey
                ]
            ];
            
        
    }
}
