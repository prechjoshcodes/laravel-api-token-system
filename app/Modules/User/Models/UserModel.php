<?php

namespace App\Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;
//import Models 
use App\Modules\Auth\Models\SessionModel;

class UserModel extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'users';
    public $timestamps = true;

    // Mass assignable fields
    protected $fillable = [
        'email',
        'password_hash',
        'role',
    ];

    // Hidden fields (won't show in JSON responses)
    protected $hidden = [
        'password_hash',
    ];

    // Casts
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER = 'user';

    /**
     * Automatically hash the password when setting it
     */
    public function setPasswordHashAttribute($value)
    {
        $this->attributes['password_hash'] = Hash::make($value);
    }


    public function sessions()
    {
        return $this->hasMany(SessionModel::class, 'user_id');
    }

}
