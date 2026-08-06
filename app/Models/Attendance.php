<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use LogsActivity;

    public const SHIFT_DAY = 'day';
    public const SHIFT_NIGHT = 'night';
    public const SHIFT_BOTH = 'both';

    protected $fillable = ['employee_id', 'agent_id', 'date', 'status', 'shift'];

    protected $casts = [
        'date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(SecurityEmployee::class, 'employee_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function isPresent(): bool
    {
        return $this->status === 'present';
    }

    /**
     * Pay units for salary ledger: day/night = 1, both = 2, absent/null = 0.
     */
    public function shiftUnits(): float
    {
        if (! $this->isPresent() || ! $this->shift) {
            return 0;
        }

        return match ($this->shift) {
            self::SHIFT_BOTH => 2.0,
            self::SHIFT_DAY, self::SHIFT_NIGHT => 1.0,
            default => 0,
        };
    }

    public function shiftLabel(): ?string
    {
        return match ($this->shift) {
            self::SHIFT_DAY => 'Day',
            self::SHIFT_NIGHT => 'Night',
            self::SHIFT_BOTH => 'Both',
            default => null,
        };
    }
}
