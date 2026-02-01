<?php
namespace App\Modules\Auth\UseCases;
//import The Domain Class
use App\Modules\Auth\Domains\LogoutDomain;

class LogoutUseCase
{

    public function __construct(protected LogoutDomain $logoutDomain){}

    public function handle(int $userId): array
    {
         return $this->logoutDomain->execute($userId);
    }
}
