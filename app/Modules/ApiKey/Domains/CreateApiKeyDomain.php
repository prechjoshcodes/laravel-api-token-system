<?php
namespace App\Modules\ApiKey\Domains;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class CreateApiKeyDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($userID, $txtName,  $setsPermision): array
    {
       
             // Step 1 - call the create token function and get the api token
            $plainApiKey = $this->apiKeyRepo->create($userID, $txtName, $setsPermision);
            if($plainApiKey === "" || $plainApiKey === null){
                 Log::error("Creating & Getting new Plain ApiToken failed at Domain level, which is not suppose to be so.", [
                    'user_id' =>  $userID ?? null,
                    'api_key_name' => $txtName,
                 ]);
                 return [
                        'SUCCESS' => false,
                        'STATUS_CODE' => '500',
                        'MESSAGE_CODE' => 'CREATE_API_KEY_ERROR',
                        'MESSAGE' => 'The system was unable to create new admin, try again later . ',
                        'DATA' => []
                    ];
            }


            // Step 2 - Return Success  
            return [
                'SUCCESS' => true,
                'STATUS_CODE' => '200',
                'MESSAGE_CODE' => 'CREATE_API_KEY_SUCCESS',
                'MESSAGE' => 'API key created successfully.',
                'DATA' => [
                    'API_KEY' => $plainApiKey,
                ]
            ];
            
        
    }
}
