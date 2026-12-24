<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenancePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'plan_code',
        'trigger_type',
        'interval_days',
        'interval_hours',
        'last_completion_date',
        'last_completion_hours',
        'is_active',
    ];

    protected $casts = [
        'trigger_type' => 'string',
        'interval_days' => 'integer',
        'interval_hours' => 'integer',
        'last_completion_date' => 'date',
        'last_completion_hours' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class)->latest();
    }

    public function lastWorkOrder()
    {
        return $this->hasMany(WorkOrder::class)->latest()->first();
    }

    /**
     * Get the due status of this maintenance plan.
     *
     * Returns one of:
     * - 'not_due' - plan is not yet due
     * - 'due' - plan is due (equality or past threshold)
     * - 'overdue' - past the due threshold
     * - 'due_today' - due today (one day before threshold)
     * - 'no_baseline' - no completion date/hours set
     * - 'due_soon' - within a small margin of the threshold
     */
    public function getDueStatus()
    {
        if ($this->trigger_type === 'calendar') {
            return $this->calendarDueStatus();
        }
        if ($this->trigger_type === 'running_hour') {
            return $this->hoursDueStatus();
        }
        if ($this->trigger_type === 'dual') {
            return $this->dualDueStatus();
        }

        return 'not_due';
    }

    /**
     * Calendar trigger: due when current date >= calendar_due_date
     * Due date = last_completion_date + interval_days
     * Equality means Due; past threshold means Overdue.
     */
    public function calendarDueStatus()
    {
        if (! $this->last_completion_date) {
            return 'no_baseline';
        }

        $dueDate = Carbon::parse($this->last_completion_date)->addDays($this->interval_days);
        $today = Carbon::today('Asia/Kuala_Lumpur');

        if ($today->gt($dueDate)) {
            return 'overdue';
        }

        if ($today->gte($dueDate)) {
            return 'due';
        }

        return 'not_due';
    }

    /**
     * Running-hour trigger: due when current_cumulative_hours >= hours_due_at
     * hours_due_at = last_completion_hours + interval_hours
     * Equality means Due; past threshold means Overdue.
     */
    public function hoursDueStatus()
    {
        if (is_null($this->last_completion_hours)) {
            return 'no_baseline';
        }

        $asset = $this->asset;
        $lastMeter = $asset ? $asset->meterReadings()->first() : null;
        $currentHours = $lastMeter ? (float) $lastMeter->cumulative_hours : 0.0;
        $dueAt = (float) $this->last_completion_hours + (float) $this->interval_hours;

        if ($currentHours > $dueAt + 0.01) {
            return 'overdue';
        }

        if ($currentHours >= $dueAt - 0.01) {
            return 'due';
        }

        return 'not_due';
    }

    /**
     * Dual-trigger: due when EITHER calendar OR hours trigger is reached.
     * OR logic - plan becomes due when either trigger is reached.
     * Equality at the threshold means Due.
     */
    public function dualDueStatus()
    {
        $calendar = $this->calendarDueStatus();
        $hours = $this->hoursDueStatus();

        if ($calendar === 'no_baseline' || $hours === 'no_baseline') {
            return 'no_baseline';
        }

        $calendarTriggered = $calendar === 'due' || $calendar === 'overdue';
        $hoursTriggered = $hours === 'due' || $hours === 'overdue';

        if ($calendarTriggered || $hoursTriggered) {
            $reasons = [];
            if ($calendarTriggered) {
                $reasons[] = 'calendar';
            }
            if ($hoursTriggered) {
                $reasons[] = 'hours';
            }

            return 'due ('.implode(' + ', $reasons).')';
        }

        return 'not_due';
    }

    /**
     * Check if this plan is due (any status that is not 'not_due' and 'no_baseline')
     */
    public function isDue()
    {
        $status = $this->getDueStatus();

        return $status !== 'not_due' && $status !== 'no_baseline';
    }

    /**
     * Get the calendar due date as Carbon
     */
    public function calendarDueDate()
    {
        if (! $this->last_completion_date) {
            return null;
        }

        return Carbon::parse($this->last_completion_date)->addDays($this->interval_days);
    }

    /**
     * Get running-hour due info
     */
    public function getHoursDueInfo()
    {
        if (! $this->last_completion_hours) {
            return ['no_baseline' => true, 'current_hours' => 0, 'due_at' => 0, 'remaining' => 0];
        }

        $asset = $this->asset;
        $lastMeter = $asset ? $asset->meterReadings()->first() : null;
        $currentHours = $lastMeter ? $lastMeter->cumulative_hours : 0;
        $dueAt = $this->last_completion_hours + $this->interval_hours;
        $remaining = max(0, $dueAt - $currentHours);

        return [
            'no_baseline' => false,
            'current_hours' => (float) $currentHours,
            'due_at' => (float) $dueAt,
            'remaining' => (float) $remaining,
        ];
    }

    /**
     * Get due date / status information for display
     */
    public function getDueDateInfo()
    {
        if ($this->trigger_type === 'calendar' && $this->last_completion_date) {
            return [
                'type' => 'calendar',
                'due_date' => $this->calendarDueDate(),
                'status' => $this->calendarDueStatus(),
            ];
        }
        if ($this->trigger_type === 'running_hour' && $this->last_completion_hours) {
            return [
                'type' => 'running_hour',
                'current_hours' => $this->getHoursDueInfo()['current_hours'],
                'due_at' => $this->getHoursDueInfo()['due_at'],
                'remaining' => $this->getHoursDueInfo()['remaining'],
                'status' => $this->hoursDueStatus(),
            ];
        }
        if ($this->trigger_type === 'dual') {
            return [
                'type' => 'dual',
                'calendar_status' => $this->calendarDueStatus(),
                'hours_status' => $this->hoursDueStatus(),
                'is_due' => $this->isDue(),
            ];
        }

        return ['type' => 'unknown', 'status' => 'not_due'];
    }
}
