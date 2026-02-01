<?php

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
//import Models 
use App\Modules\User\Models\UserModel;

class SessionModel extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'sessions';
    public $timestamps = false;

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'token_hash',
        'device_fingerprint',
        'device_unique_id',
        'expires_at',
        'status',
    ];

    // Casts
    protected $casts = [
        'expires_at' => 'datetime',
    ];
    
    protected $attributes = [
        'status' => self::STATUS_ACTIVE,
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_DISABLED = 'disabled';

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(UserModel::class);
    }

    /**
     * Scope: Active sessions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('expires_at', '>', Carbon::now());
    }

    /**
     * Mark session as disabled
     */
    public function deactivate()
    {
        $this->status = 'disabled';
        $this->save();
    }

  
}
