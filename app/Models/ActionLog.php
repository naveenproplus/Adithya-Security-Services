<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $fillable = [
        'refer_id',
        'model',
        'action',
        'old_data',
        'new_data',
        'ip',
        'user_id',
        'agent_id',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];

    public static function logLogin(User $user, bool $remember = false, ?string $guard = 'admin'): void
    {
        static::create([
            'user_id' => $user->id,
            'model' => User::class,
            'refer_id' => $user->id,
            'action' => 'login',
            'new_data' => [
                'guard' => $guard,
                'email' => $user->email,
                'remember' => $remember,
                'user_agent' => request()->userAgent(),
            ],
            'ip' => request()->ip(),
        ]);
    }

    public static function logAgentLogin(Agent $agent): void
    {
        static::create([
            'agent_id' => $agent->id,
            'model' => Agent::class,
            'refer_id' => $agent->id,
            'action' => 'login',
            'new_data' => [
                'guard' => 'sanctum',
                'mobile' => $agent->mobile,
                'user_agent' => request()->userAgent(),
            ],
            'ip' => request()->ip(),
        ]);
    }

    public static function logAgentLogout(Agent $agent): void
    {
        static::create([
            'agent_id' => $agent->id,
            'model' => Agent::class,
            'refer_id' => $agent->id,
            'action' => 'logout',
            'new_data' => [
                'guard' => 'sanctum',
                'mobile' => $agent->mobile,
                'user_agent' => request()->userAgent(),
            ],
            'ip' => request()->ip(),
        ]);
    }
}
