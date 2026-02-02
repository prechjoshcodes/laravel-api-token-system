<?php
namespace App\Modules\ApiKey\Domains;
use Illuminate\Support\Facades\Log;
//import ApiKey Repository
use App\Modules\ApiKey\Repositories\ApiKeyRepository;

class RotateApiKeyDomain
{
    public function __construct(
        protected ApiKeyRepository $apiKeyRepo
    ) {}

    public function execute($userId, string $apiKeyHash, bool $isRegularUser): array
    {
        // Validate key exists and not revoked
        $apiKey = $this->apiKeyRepo->validate($apiKeyHash);
        if (!$apiKey) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '404',
                'MESSAGE_CODE' => 'API_KEY_NOT_FOUND',
                'MESSAGE' => 'You tried to rotate a non-existing API key.',
                 'DATA' => []
            ];
        }

        // Check ownership for regular users
        if ($isRegularUser && $apiKey->user_id !== $userId) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => '403',
                'MESSAGE_CODE' => 'UNAUTHORIZED',
                'MESSAGE' => 'You are not allowed to rotate this API Key.',
                'DATA' => []
            ];
        }

        // Check if key is revoked
        if ($apiKey->is_revoked) {
            return [
                'SUCCESS' => false,
                'STATUS_CODE' => 409,
                'MESSAGE_CODE' => 'API_KEY_REVOKED',
                'MESSAGE' => 'Revoked API keys cannot be rotated.',
                'DATA' => []
            ];
        }

        // Rotate key
        $newPlainKey = $this->apiKeyRepo->rotateByHash($apiKeyHash);

        return [
            'SUCCESS' => true,
            'STATUS_CODE' => '200',
            'MESSAGE_CODE' => 'ROTATE_API_KEY_SUCCESS',
            'MESSAGE' => 'API key rotated successfully.',
            'DATA' => [
                'API_KEY' => $newPlainKey
            ]
        ];
    }

}
