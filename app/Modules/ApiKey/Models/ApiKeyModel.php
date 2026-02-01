<?php

namespace App\Modules\ApiKey\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApiKeyModel extends Model
{
    use HasFactory;

    protected $table = 'api_keys';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'name',
        'key_hash',
        'permissions',
        'last_used_at',
        'expires_at',
        'is_revoked',
    ];

    protected $casts = [
        'permissions'  => 'array',
        'is_revoked'   => 'boolean',
        'last_used_at' => 'datetime',
        'expires_at'   => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    protected $hidden = [
        'key_hash',
    ];
}
