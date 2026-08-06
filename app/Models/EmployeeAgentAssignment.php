<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAgentAssignment extends Model
{
    protected $fillable = ['employee_id', 'agent_id', 'effective_from', 'effective_to'];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to'   => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(SecurityEmployee::class, 'employee_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
