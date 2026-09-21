<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'agent_id',
        'name',
        'mobile',
        'email',
        'address',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function securityEmployees()
    {
        return $this->hasMany(SecurityEmployee::class);
    }

    /**
     * Display label for selects: "Company Name (Agent Name - mobile)".
     */
    public function getSelectLabelAttribute(): string
    {
        $agent = $this->agent;
        if (! $agent) {
            return $this->name;
        }

        return sprintf('%s (%s - %s)', $this->name, $agent->name, $agent->mobile);
    }
}
