<?php

namespace App\Modules\User\Repositories;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
//import Usermodel 
use App\Modules\User\Models\UserModel;

class UserRepository
{
    /**
     * Check if a user is admin by user ID
     */
    public function isAdmin(int $userId): bool
    {
        try {
            return Cache::remember("user_role:{$userId}", 600, function () use ($userId) {
                $user = UserModel::find($userId);
                return $user ? $user->role === UserModel::ROLE_ADMIN : false;
            });
        } catch (\Throwable $e) {
            Log::error("Failed to check if user is admin", [
                'user_id' => $userId,
                'Error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Update user's password
     */
    /**
     * Update user's password
     */
    public function updatePassword(int $userId, string $oldPassword, string $newPassword): bool
    {
        try {
            return DB::transaction(function () use ($userId, $oldPassword, $newPassword) {

                // Strict fetch — authenticated user MUST exist
                $user = UserModel::findOrFail($userId);

                // Verify old password
                if (!Hash::check($oldPassword, $user->password_hash)) {
                    Log::warning("Change password failed — old password mismatch.", [
                        'user_id' => $userId,
                    ]);
                    return false; // could also throw custom exception if preferred
                }

                // Update password (auto-hashed via model mutator)
                $user->password_hash = $newPassword;
                $user->save();

                // Optional: revoke all sessions (if using Laravel sessions or tokens)
                // $user->sessions()->delete();

                Log::info("Password changed successfully.", [
                    'user_id' => $userId,
                ]);

                return true;
            });
        } catch (ModelNotFoundException $e) {
            // This should never happen in authenticated routes
            Log::critical("Authenticated user not found during password update", [
                'user_id' => $userId,
            ]);
            return false; // or throw exception depending on your error strategy
        } catch (\Throwable $e) {
            Log::error("Failed to update password", [
                'user_id' => $userId,
                'Error' => $e->getMessage(),
            ]);
            throw $e; // propagate for controller-level handling
        }
    }


    /**
     * Update user's email
     */
    public function updateEmail(int $userId, string $newEmail): bool
    {
        try {
             return DB::transaction(function () use ($userId, $newEmail) {

                // Strict fetch — authenticated user MUST exist
                $user = UserModel::findOrFail($userId);

                $user->email = $newEmail;
                $user->save();

                return true;
            });
        } catch (ModelNotFoundException $e) {
            // This should never happen in authenticated routes
            Log::critical("Authenticated user not found during email update", [
                'user_id' => $userId,
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error("Failed to update email", [
                'user_id' => $userId,
                'new_email' => $newEmail,
                'Error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Check if email already exists for other users
     */
    public function emailExists(int $userId, string $email): bool
    {
        try {
            return UserModel::where('email', $email)
                ->where('id', '<>', $userId)
                ->exists();
        } catch (\Throwable $e) {
            Log::error("Failed to check if email exists", [
                'user_id' => $userId,
                'email' => $email,
                'Error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Create an admin user
     */
    public function createAdmin(int $userId, string $email, string $password): UserModel
    {
        try {
            $admin = UserModel::create([
                'email' => $email,
                'password_hash' => $password, // will auto-hash
                'role' => UserModel::ROLE_ADMIN,
            ]);

            return $admin;
        } catch (\Throwable $e) {
            Log::error("Failed to create admin user", [
                'user_id' => $userId,
                'email' => $email,
                'Error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get user by email (for login)
     */
    public function getByEmail(string $email): ?UserModel
    {
        try {
            return UserModel::where('email', $email)->first();
        } catch (\Throwable $e) {
            Log::error("Failed to get user by email", [
                'email' => $email,
                'Error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Register a new user (role defaults to 'user')
     */
    public function registerUser(string $email, string $password): UserModel
    {
        try {
            $user = UserModel::create([
                'email' => $email,
                'password_hash' => $password, // will auto-hash
                'role' => UserModel::ROLE_USER,
            ]);

            return $user;
        } catch (\Throwable $e) {
            Log::error("Failed to register new user at repository level.", [
                'Email' => $email,
                'Exception' => get_class($e),
            ]);
            throw $e;
        }
    }
}
