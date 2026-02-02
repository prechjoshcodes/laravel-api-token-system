<?php

namespace App\Modules\ApiKey\UseCases;

//import CreateApiKeyDomain Domain 
use App\Modules\ApiKey\Domains\CheckApiKeyDomain;


class CheckApiKeyUseCase
{
     public function __construct(
        protected CheckApiKeyDomain $checkApiKeyDomain,
    ) {}


    public function handle($txtApiKey): array
    {

        // Step 1 — Call domain class
        $result = $this->checkApiKeyDomain->execute($txtApiKey);

        // Step 4 - return result array to Controller 
        return $result;
       
    }
}
