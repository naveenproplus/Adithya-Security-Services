<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class OvertimeEntry extends Model
{
    use LogsActivity;

    protected $fillable = ['employee_id', 'agent_id', 'date', 'hours'];

    protected $casts = [
        'date'  => 'date',
        'hours' => 'decimal:2',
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
