<?php
namespace App\Modules\ApiKey\Domain;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class RevokeApiKeyDomain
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
                    'MESSAGE' => 'You revoke an empty API Key.',
                ];
            }
            if ($isRegularUser && $apiKey->user_id !== $userId) {
                return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '403',
                        'MESSAGE_CODE' => 'UNAUTHORIZED',
                        'MESSAGE' => 'You are not allowed to revoke this API Key.',
                    ];
            }

            $this->apiKeyRepo->revoke($apiKeyID);

            $apiKey = $this->apiKeyRepo->revoke($apiKeyID);
            
            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'REVOKE_API_KEYS_SUCCESS',
                'MESSAGE' => 'You revoked this API key successfully.',
            ];
            
        
    }
}
