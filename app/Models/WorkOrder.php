<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_id',
        'asset_id',
        'assigned_technician',
        'state',
        'actual_completion_date',
        'actual_completion_hours',
        'submission_date',
        'submitted_by',
        'approval_date',
        'approved_by',
        'return_reason',
        'evidence_notes',
    ];

    protected $casts = [
        'state' => 'string',
        'actual_completion_date' => 'date',
        'actual_completion_hours' => 'decimal:2',
        'submission_date' => 'date',
        'approval_date' => 'date',
    ];

    public function plan()
    {
        return $this->belongsTo(MaintenancePlan::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_technician');
    }

    public function spareMovements()
    {
        return $this->hasMany(SpareMovement::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('state', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('state', 'in_progress');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('state', 'submitted');
    }

    public function scopeClosed($query)
    {
        return $query->where('state', 'closed');
    }

    /**
     * Check if state transition is valid.
     *
     * Valid transitions:
     * - open → in_progress (technician starts work)
     * - in_progress → submitted (technician submits completed work)
     * - submitted → closed (chief engineer approves/closes)
     * - submitted → in_progress (chief engineer returns with reason)
     */
    public function isValidTransition($fromState, $toState, $userRole)
    {
        $validTransitions = [
            'open' => ['in_progress'],
            'in_progress' => ['submitted', 'open'], // open if returned by chief engineer
            'submitted' => ['closed', 'in_progress'], // closed if approved, in_progress if returned
            'closed' => [], // closed is terminal
        ];

        return \in_array($toState, $validTransitions[$fromState] ?? []);
    }

    /**
     * Transition work order to a new state.
     *
     * @return array ['success' => bool, 'message' => string]
     */
    public function transitionState($toState, $user)
    {
        $fromState = $this->state;

        // Validate transition
        if (! $this->isValidTransition($fromState, $toState, $user->role)) {
            return ['success' => false, 'message' => "Invalid state transition from {$fromState} to {$toState}"];
        }

        // Prevent closing an already closed work order
        if ($toState === 'closed' && $this->state === 'closed') {
            return ['success' => false, 'message' => 'This work order is already closed.'];
        }

        // Set completion data based on new state
        $now = Carbon::now('Asia/Kuala_Lumpur');

        if ($toState === 'submitted') {
            // Technician submitting completed work
            $this->submission_date = $now;
            $this->submitted_by = $user->id;
            $this->actual_completion_date = $now;
        } elseif ($toState === 'closed') {
            // Chief Engineer closing the work order
            $this->approval_date = $now;
            $this->approved_by = $user->id;
            // Update the maintenance plan baseline
            $plan = $this->plan;
            if ($plan) {
                $plan->last_completion_date = $this->actual_completion_date;
                $plan->last_completion_hours = $this->actual_completion_hours;
                $plan->save();
            }
        } elseif ($toState === 'in_progress' && $fromState === 'submitted') {
            // Chief Engineer returning work to in progress
            // Preserve the submission details
            // The return_reason is already set on the work order
        }

        $this->state = $toState;
        $this->save();

        return ['success' => true, 'message' => "Work order transitioned from {$fromState} to {$toState}"];
    }

    /**
     * Check if this work order can be submitted by the given user.
     */
    public function canBeSubmittedBy($userId)
    {
        // Technician can submit their own work orders in progress
        // Chief Engineer can submit any work order
        if (! $userId) {
            return false;
        }
        $userRole = User::find($userId)?->role;

        return ($userRole === 'technician' && $this->state === 'in_progress')
            || $userRole === 'chief_engineer';
    }

    /**
     * Check if this work order can be approved/closed by the given user.
     */
    public function canBeClosedBy($userId)
    {
        if (! $userId) {
            return false;
        }

        return User::find($userId)?->role === 'chief_engineer';
    }

    /**
     * Check if this work order can be returned by the given user.
     */
    public function canBeReturnedBy($userId)
    {
        if (! $userId) {
            return false;
        }

        return User::find($userId)?->role === 'chief_engineer';
    }
}
