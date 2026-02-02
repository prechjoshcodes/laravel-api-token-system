<?php
namespace App\Modules\ApiKey\Domains;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class ViewUserApiKeysDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($userID, $perPage): array
    {
       
             // Step 1 - call the create token function and get the api token
            $apikeys = $this->apiKeyRepo->getByUser($userID, $perPage);
            
            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'USER_API_KEYS_SUCCESS',
                'MESSAGE' => 'Here are your API-KEY records.',
                'DATA' => [
                    'API_KEYS' => $apikeys,
                ]
            ];
            
        
    }
}
