<?php
namespace App\Modules\ApiKey\Domains;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class AssignPermissionDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($userId,  $apiKeyHash, $setsPermision, $isRegularUser): array
    {
       
            $apiKey = $this->apiKeyRepo->validate($apiKeyHash);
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
                        'MESSAGE' => 'You are not allowed to assign permission to this API Key.',
                    ];
            }

            if ($apiKey->is_revoked) {
                return [
                    'SUCCESS' => false,
                    'STATUS_CODE' => 409,
                    'MESSAGE_CODE' => 'API_KEY_REVOKED',
                    'MESSAGE' => 'Revoked API keys cannot be modified.',
                ];
            }


            $this->apiKeyRepo->updatePermissions($apiKeyHash, $setsPermision);
            
            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'ASSIGN_PERMISSION_SUCCESS',
                'MESSAGE' => 'API key permissions updated successfully.',
            ];
            
        
    }
}
