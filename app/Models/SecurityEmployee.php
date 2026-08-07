<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SecurityEmployee extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'agent_id',
        'name',
        'mobile',
        'photo',
        'address',
        'id_proof_type',
        'id_proof_file',
        'work_location',
        'daily_salary',
        'extra_hour_rate',
        'is_active',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'daily_salary'     => 'decimal:2',
        'extra_hour_rate'  => 'decimal:2',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'employee_id');
    }

    public function overtimeEntries()
    {
        return $this->hasMany(OvertimeEntry::class, 'employee_id');
    }

    public function salaryRates()
    {
        return $this->hasMany(EmployeeSalaryRate::class, 'employee_id')->orderByDesc('effective_from');
    }

    public function assignments()
    {
        return $this->hasMany(EmployeeAgentAssignment::class, 'employee_id');
    }

    public function currentAssignment()
    {
        return $this->hasOne(EmployeeAgentAssignment::class, 'employee_id')->whereNull('effective_to');
    }

    public function advances()
    {
        return $this->hasMany(Advance::class, 'employee_id');
    }

    public function deductions()
    {
        return $this->hasMany(SalaryDeduction::class, 'employee_id');
    }

    public function salarySummaries()
    {
        return $this->hasMany(MonthlySalarySummary::class, 'employee_id');
    }

    public function salaryLedger()
    {
        return $this->hasMany(SalaryLedger::class, 'employee_id');
    }

    /**
     * Whether this employee is currently assigned to the given agent.
     * Cast IDs to int — MySQL/PDO may return agent_id as string, which breaks strict !== checks.
     */
    public function belongsToAgent(Agent $agent): bool
    {
        return (int) $this->agent_id === (int) $agent->id;
    }

    /**
     * Get the effective daily_salary and extra_hour_rate for a specific date.
     */
    public function getEffectiveRate(\Carbon\Carbon $date): ?EmployeeSalaryRate
    {
        return $this->salaryRates()
            ->where('effective_from', '<=', $date->toDateString())
            ->first();
    }
}
