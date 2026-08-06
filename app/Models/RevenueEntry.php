<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class RevenueEntry extends Model
{
    use LogsActivity;

    protected $fillable = ['recorded_by', 'amount', 'client_label', 'date', 'salary_period', 'notes'];

    protected $casts = [
        'date'   => 'date',
        'amount' => 'decimal:2',
    ];

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
