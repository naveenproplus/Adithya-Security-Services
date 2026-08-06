<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryLedger extends Model
{
    protected $table = 'salary_ledger';

    protected $fillable = [
        'employee_id',
        'date',
        'type',
        'amount',
        'rate_snapshot',
        'quantity_snapshot',
        'salary_period',
    ];

    protected $casts = [
        'date'              => 'date',
        'amount'            => 'decimal:2',
        'rate_snapshot'     => 'decimal:2',
        'quantity_snapshot' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(SecurityEmployee::class, 'employee_id');
    }
}
