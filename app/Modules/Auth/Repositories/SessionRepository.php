<?php
namespace App\Modules\Auth\Repositories;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
// import Eloquent Model
use App\Modules\Auth\Models\SessionModel;

class SessionRepository
{
    // (METHOD:) ** CREATE NEW SESSION
    public function create(array $data): SessionModel
    {
        try {
            $session = SessionModel::create($data);
            // Cache key
            $cacheKey = "session:{$session->user_id}:{$session->device_unique_id}";
            // Store in Redis (sliding expiration)
            Cache::put(
                $cacheKey,
                $session->toArray(),
                now()->addMinutes(config('session.cache_expiration_minutes'))
            );
            return $session;

        } catch (\Throwable $e) {
            Log::error("Failed to create new session.", [
                'user_id' => $data['user_id'] ?? null,
                'device_unique_id' => $data['device_unique_id'] ?? null,
                'Error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    // (METHOD:) ** CHECK SESSION WITH USERID & UNIQUE DEVICE ID
    public function findActiveByUserDevice(int $userId, string $deviceId)
    {
        // The Cashe Key
        $cacheKey = "session:{$userId}:{$deviceId}";

        try {
            // 1. --- Try Redis first
            $cached = Cache::get($cacheKey);
            if ($cached) {
                // Refresh TTL to implement sliding expiration
                Cache::put(
                    $cacheKey,
                    $cached,
                    now()->addMinutes(config('session.cache_expiration_minutes'))
                );

                // Ensure cached data has ID
                if (!isset($cached['id'])) {
                    Log::warning('Cached session missing ID', ['user_id' => $userId, 'device_id' => $deviceId]);
                    return null;
                }
                // Hydrate as real Eloquent model
                return SessionModel::newFromBuilder($cached);
            }
            
            //️ 2. --- Fallback to DB
            $session =  SessionModel::where('user_id', $userId)
                ->where('device_unique_id', $deviceId)
                ->where('status', SessionModel::STATUS_ACTIVE)
                ->first();
            
            // 3. --- Store in Memory/Redis if found
            if ($session) {
                Cache::put(
                    $cacheKey,
                    $session->toArray(),
                    now()->addMinutes(config('session.cache_expiration_minutes'))
                );
            }

            return $session;

        } catch (\Throwable $e) {
            Log::error("Failed to search session by userId and unique device ID.", [
                'UserID' => $userId,
                'DeviceID' => $deviceId,
                'Error' => $e->getMessage(),
            ]);
            throw $e; 
        }
    }

    // (METHOD:) ** DESTROY ACTIVE SESSION
    public function deactivateSession(SessionModel $session): void
    {
        try {
            $session->deactivate();
            Cache::forget("session:{$session->user_id}:{$session->device_unique_id}");

        } catch (\Throwable $e) {
            Log::error("Failed to deactivate session if expired.", [
                'SessionID' => $session->id,
                'Error' => $e->getMessage(),
            ]);
            throw $e; 
        }
    }


    // (METHOD:) ** LOGOUT ALL ACTIVE SESSIONS FOR A USER
    public function deactivateAllSessions(int $userId): bool
    {
        try {
            $hasUpdated = false;
            // Step 1 --- Process active sessions in chunks to reduce memory usage
            SessionModel::where('user_id', $userId)
                ->where('status', SessionModel::STATUS_ACTIVE)
                ->chunkById(100, function ($sessions) use (&$hasUpdated) {
                    
                    $ids = $sessions->pluck('id')->toArray();

                    if (!empty($ids)) {
                        // Bulk update status in DB
                        SessionModel::whereIn('id', $ids)
                            ->update(['status' => SessionModel::STATUS_DISABLED]);

                        $hasUpdated = true;

                        // Clear cache for each session
                        foreach ($sessions as $session) {
                            Cache::forget("session:{$session->user_id}:{$session->device_unique_id}");
                        }
                    }
                });

            return $hasUpdated;

        } catch (\Throwable $e) {
            Log::error("Failed to deactivate all sessions for user.", [
                'UserID' => $userId,
                'Error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }




  
}
