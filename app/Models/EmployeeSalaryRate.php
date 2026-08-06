<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSalaryRate extends Model
{
    protected $fillable = ['employee_id', 'daily_salary', 'extra_hour_rate', 'effective_from'];

    protected $casts = [
        'daily_salary'    => 'decimal:2',
        'extra_hour_rate' => 'decimal:2',
        'effective_from'  => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(SecurityEmployee::class, 'employee_id');
    }
}
