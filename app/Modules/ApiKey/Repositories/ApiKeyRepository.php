<?php

namespace App\Modules\ApiKey\Repositories;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Modules\ApiKey\Models\ApiKeyModel;

class ApiKeyRepository
{
    /**
     * Create a new API key
     * Returns plaintext key ONCE
     */
    public function create(
        int $userId,
        string $name,
        array $permissions = [],
        ?Carbon $expiresAt = null
    ): string {
        try {
            $plainKey = Str::random(64);
            $keyHash  = hash('sha256', $plainKey);

            // Use default expiration if none provided (e.g., 30 days from now)
            $expiresAt = $expiresAt ?? Carbon::now()->addDays(30);

            ApiKeyModel::create([
                'user_id'     => $userId,
                'name'        => $name,
                'key_hash'    => $keyHash,
                'permissions' => $permissions,
                'expires_at'  => $expiresAt,
                'is_revoked'  => false,
            ]);

            return $plainKey;
        } catch (\Throwable $e) {
            Log::error('Failed to create API key', [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);
            throw $e;
        }
    }


    /**
     * Get API keys for a specific user (masked)
     */
    public function getByUser(int $userId, $perPage)
    {
       return ApiKeyModel::where('user_id', $userId)
            ->select('id','name','permissions','last_used_at','expires_at','is_revoked','created_at')
            ->orderByDesc('id')
            ->limit($perPage)->get();  // Will add pagination later
    }

    /**
     * Get all API keys (admin)
     */
    public function getAll( $perPage)
    {
        return ApiKeyModel::orderByDesc('id')->limit($perPage)->get(); // Will add pagination later
    }

    /**
     * Revoke an API key
     */
    public function revoke(string $apiKeyHash)
    {
        try {
            $apiKey =  ApiKeyModel::where('key_hash', $apiKeyHash)->firstOrFail(); 
            $apiKey->is_revoked = true;
            $apiKey->save();

            Cache::forget("api_key:{$apiKey->key_hash}");

            return $apiKey;
        } catch (\Throwable $e) {
            Log::error('Failed to revoke API key', [
                'api_key_id' => $apiKeyHash,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Rotate API key
     * Returns new plaintext key
     */
    public function rotate(int $apiKeyId): string
    {
        try {
            return DB::transaction(function () use ($apiKeyId) {
                $apiKey = ApiKeyModel::findOrFail($apiKeyId);

                $newPlainKey = Str::random(64);
                $newHash     = hash('sha256', $newPlainKey);

                Cache::forget("api_key:{$apiKey->key_hash}");

                $apiKey->key_hash = $newHash;
                $apiKey->last_used_at = null;
                //$apiKey->is_revoked = false;
                $apiKey->save();

                return $newPlainKey;
            });
        } catch (\Throwable $e) {
            Log::error('Failed to rotate API key', [
                'api_key_id' => $apiKeyId,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Assign permissions to API key
     */
    public function updatePermissions(string $apiKeyHash, array $permissions): bool
    {
        try {
            $apiKey =  ApiKeyModel::where('key_hash', $apiKeyHash)->firstOrFail();
            $apiKey->permissions = $permissions;
            $apiKey->save();

            return true;
        } catch (\Throwable $e) {
            Log::error('Failed to update API key permissions', [
                'api_key_id' => $apiKeyHash,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Validate API key (used by middleware)
     */
    public function validateByHasg(string $plainKey): ?ApiKeyModel
    {
        $keyHash = hash('sha256', $plainKey);

        return Cache::remember(
            "api_key:{$keyHash}",
            60,
            function () use ($keyHash) {
                return ApiKeyModel::where('key_hash', $keyHash)
                    ->where('is_revoked', false)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    })
                    ->first();
            }
        );
    }
    public function validate(string $apiKeyHash): ?ApiKeyModel
    {
        return Cache::remember(
            "api_key:{$apiKeyHash}",
            60,
            function () use ($apiKeyHash) {
                return ApiKeyModel::where('key_hash', $apiKeyHash)
                    ->where('is_revoked', false)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                    })
                    ->first();
            }
        );
    }

    public function revokeByKey(string $apiKeyHash)
    {
        try {
            // Do NOT hash it again
            $apiKey = ApiKeyModel::where('key_hash', $apiKeyHash)->firstOrFail();

            $apiKey->is_revoked = true;
            $apiKey->save();

            Cache::forget("api_key:{$apiKeyHash}");

            return $apiKey;
        } catch (\Throwable $e) {
            Log::error('Failed to revoke API key', [
                'api_key_hash' => $apiKeyHash,
                'error'        => $e->getMessage(),
            ]);
            throw $e;
        }
    }





    /**
     * Update last-used timestamp
     */
    public function touchUsage(ApiKeyModel $apiKey): void
    {
        try {
            $apiKey->last_used_at = now();
            $apiKey->save();
        } catch (\Throwable $e) {
            Log::warning('Failed to update API key usage time', [
                'api_key_id' => $apiKey->id,
            ]);
        }
    }

    /**
     * Find API key by ID (no mutation, no exception)
     */
    public function findById(int $apiKeyId): ?ApiKeyModel
    {
        try {
            return ApiKeyModel::where('id', $apiKeyId)->first();
        } catch (\Throwable $e) {
            Log::error('Failed to fetch API key by ID', [
                'api_key_id' => $apiKeyId,
                'exception'  => get_class($e),
                'message'    => $e->getMessage(),
            ]);

            return null;
        }
    }


    /**
     * Rotate API key by plain key
     */
    public function rotateByKey(string $plainKey): string
    {
        try {
            return DB::transaction(function () use ($plainKey) {
                $keyHash = hash('sha256', $plainKey);
                $apiKey = ApiKeyModel::where('key_hash', $keyHash)->firstOrFail();

                $newPlainKey = Str::random(64);
                $newHash = hash('sha256', $newPlainKey);

                Cache::forget("api_key:{$keyHash}");

                $apiKey->key_hash = $newHash;
                $apiKey->last_used_at = null;
                $apiKey->save();

                return $newPlainKey;
            });
        } catch (\Throwable $e) {
            Log::error('Failed to rotate API key', [
                'plain_key' => $plainKey,
                'error'     => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Rotate API key by its hash (do NOT hash input again)
     * Returns new plaintext key
     */
    public function rotateByHash(string $apiKeyHash): string
    {
        try {
            return DB::transaction(function () use ($apiKeyHash) {
                // Find by hash directly
                $apiKey =  ApiKeyModel::where('key_hash', $apiKeyHash) ->first(); 

                // Generate new plaintext key
                $newPlainKey = Str::random(64);
                $newHash     = hash('sha256', $newPlainKey);

                // Clear cache for old key
                Cache::forget("api_key:{$apiKeyHash}");

                // Update DB
                $apiKey->key_hash = $newHash;
                $apiKey->last_used_at = null;
                $apiKey->save();

                return $newHash; // Return the new plain key to client
            });
        } catch (\Throwable $e) {
            Log::error('Failed to rotate API key', [
                'api_key_hash' => $newHash,
                'error'        => $e->getMessage(),
            ]);
            throw $e;
        }
    }


}
