<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlySalarySummary extends Model
{
    protected $fillable = [
        'employee_id',
        'salary_period',
        'period_start',
        'period_end',
        'total_working_days',
        'present_days',
        'absent_days',
        'total_extra_hours',
        'gross_salary',
        'total_advances',
        'total_deductions',
        'net_payable',
        'is_finalized',
    ];

    protected $casts = [
        'period_start'      => 'date',
        'period_end'        => 'date',
        'gross_salary'      => 'decimal:2',
        'total_advances'    => 'decimal:2',
        'total_deductions'  => 'decimal:2',
        'net_payable'       => 'decimal:2',
        'total_extra_hours' => 'decimal:2',
        'is_finalized'      => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(SecurityEmployee::class, 'employee_id');
    }
}
