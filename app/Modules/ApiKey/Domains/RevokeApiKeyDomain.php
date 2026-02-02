<?php
namespace App\Modules\ApiKey\Domains;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class RevokeApiKeyDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($userId, string $plainKey, bool $isRegularUser): array
    {
        $apiKey = $this->apiKeyRepo->validate($plainKey); // Use validate to get ApiKeyModel
        if (!$apiKey) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '404',
                'MESSAGE_CODE' => 'API_KEY_NOT_FOUND',
                'MESSAGE' => 'You tried to revoke a non-existing API key.',
            ];
        }

        if ($isRegularUser && $apiKey->user_id !== $userId) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '403',
                'MESSAGE_CODE' => 'UNAUTHORIZED',
                'MESSAGE' => 'You are not allowed to revoke this API key.',
            ];
        }

        $this->apiKeyRepo->revokeByKey($plainKey);

        return [
            'SUCCESS' => true,
            'STATUS_CODE' => '200',
            'MESSAGE_CODE' => 'REVOKE_API_KEYS_SUCCESS',
            'MESSAGE' => 'You revoked this API key successfully.',
        ];
    }

}
