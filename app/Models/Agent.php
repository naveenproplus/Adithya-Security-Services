<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Agent extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'mobile',
        'password',
        'password1',
        'email',
        'address',
        'is_active',
    ];

    protected $hidden = ['password', 'password1', 'remember_token'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected array $hiddenFromLog = ['password', 'password1'];

    public function securityEmployees()
    {
        return $this->hasMany(SecurityEmployee::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function overtimeEntries()
    {
        return $this->hasMany(OvertimeEntry::class);
    }

    public function assignments()
    {
        return $this->hasMany(EmployeeAgentAssignment::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }
}
