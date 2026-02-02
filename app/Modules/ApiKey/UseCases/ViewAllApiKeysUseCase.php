<?php

namespace App\Modules\ApiKey\UseCases;

//import CreateApiKeyDomain Domain 
use App\Modules\ApiKey\Domains\ViewAllApiKeysDomain;


class ViewAllApiKeysUseCase
{
    public function __construct(
        protected ViewAllApiKeysDomain $viewAllApiKeysDomain
    ) {}

    public function handle(int $perPage = 20): array
    {

        // Step 1 — Call domain class
        $result = $this->viewAllApiKeysDomain->execute($perPage);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
