<?php
namespace App\Modules\User\UseCases;
//Call Domain Classes
use App\Modules\User\Domain\VerifyUserDomain;

class VerifyUserUseCase
{
    public function __construct(
        protected VerifyUserDomain $verifyUserDomain
    ) {}
    public function handle(int $userId): array
    {
        return $this->verifyUserDomain->execute($userId);
    }
}

