<?php
namespace App\Modules\Auth\UseCases;
//Call Domain Classes
use App\Modules\Auth\Domains\VerifyDomain;

class VerifyUseCase
{
    public function __construct(
        protected VerifyDomain $verifyDomain
    ) {}
    public function handle(int $userId, string $token, string $deviceId): array
    {
        return $this->verifyDomain->execute($userId, $token, $deviceId);
    }
}

