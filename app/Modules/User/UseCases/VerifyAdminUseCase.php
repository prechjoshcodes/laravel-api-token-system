<?php
namespace App\Modules\User\UseCases;
//Call Domain Classes
use App\Modules\User\Domains\VerifyAdminDomain;

class VerifyAdminUseCase
{
    public function __construct(
        protected VerifyAdminDomain $verifyAdminDomain
    ) {}
    public function handle(int $userId): array
    {
        return $this->verifyAdminDomain->execute($userId);
    }
}

