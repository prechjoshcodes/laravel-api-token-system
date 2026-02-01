<?php

use Illuminate\Support\Facades\Route;
use App\Modules\ApiKey\Controllers\ApiKeyController;

// --------------------------------------------------
// Public / Internal Endpoints (No Session Required)
// --------------------------------------------------
Route::prefix('api-keys')->group(function () {
    /**
     * API Key Validation
     * Used internally by API_AUTH middleware or external services
     */
    Route::post('check', [ApiKeyController::class, 'checkApiKey'])
        ->middleware('throttle:check-api');
});


// --------------------------------------------------
// Authenticated Endpoints (Session Required)
// --------------------------------------------------
Route::prefix('api-keys')
    ->middleware(['authenticate_session', 'throttle:limit-api-auth'])
    ->group(function () {

        /**
         * Create API Key
         */
        Route::post('/', [ApiKeyController::class, 'createApiKey']);

        /**
         * View own API keys
         */
        Route::get('/user', [ApiKeyController::class, 'viewUserApiKeys']);

        /**
         * View all API keys (Admin only)
         */
        Route::get('/', [ApiKeyController::class, 'viewAllApiKeys'])
            ->middleware('authorize_admin');

        /**
         * Revoke API key
         */
        Route::patch('{apiKeyId}/revoke', [ApiKeyController::class, 'revokeApiKey']);

        /**
         * Rotate API key
         */
        Route::patch('{apiKeyId}/rotate', [ApiKeyController::class, 'rotateApiKey']);

        /**
         * Assign permissions to API key
         */
        Route::patch('{apiKeyId}/permissions', [ApiKeyController::class, 'assignPermissions']);
    });
