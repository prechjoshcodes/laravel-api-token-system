<?php
namespace App\Modules\ApiKey\Domains;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class CheckApiKeyDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($txtApiKey): array
    {
       
             // Step 1 - call the create token function and get the api token
            $apiKey = $this->apiKeyRepo->validate($txtApiKey);

            if(!$apiKey){
                 return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '404',
                        'MESSAGE_CODE' => 'API_KEY_NOT_FOUND',
                        'MESSAGE' => 'The API Key was not found . ',
                        'DATA' => []
                    ];
            }


            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'API_KEY_VALID',
                'MESSAGE' => 'Here is the record of the API Key',
                'DATA' => [
                    'API_KEY' => $apiKey,
                ]
            ];
            
        
    }
}
