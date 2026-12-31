<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }

    /**
     * Check if user has the chief engineer role.
     */
    public function isChiefEngineer(): bool
    {
        return $this->role === 'chief_engineer';
    }

    /**
     * Check if user has the technician role.
     */
    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    /**
     * Check if user has the viewer role.
     */
    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }

    /**
     * Check if user has the system administrator role.
     */
    public function isSystemAdministrator(): bool
    {
        return $this->role === 'system_administrator';
    }

    /**
     * Check if user cannot access administrator functions.
     */
    public function cannotAccessAdmin(): bool
    {
        return ! $this->isSystemAdministrator();
    }

    /**
     * Check if user is in a operational role (not administrator).
     */
    public function isOperationalRole(): bool
    {
        return $this->role !== 'system_administrator';
    }

    /**
     * Check if user can approve/close work orders.
     */
    public function canApprove(): bool
    {
        return $this->isChiefEngineer();
    }

    /**
     * Check if user can submit work orders.
     */
    public function canSubmit(): bool
    {
        return $this->isTechnician() || $this->isChiefEngineer();
    }

    /**
     * Check if user can view authorized records.
     */
    public function canView(): bool
    {
        return true;
    }

    /**
     * Check if user cannot approve work orders.
     */
    public function cannotApprove(): bool
    {
        return ! $this->isChiefEngineer();
    }

    /**
     * Check if user cannot close work orders.
     */
    public function cannotClose(): bool
    {
        return ! $this->isChiefEngineer();
    }

    /**
     * Check if user cannot create maintenance plans.
     */
    public function cannotCreatePlans(): bool
    {
        return ! $this->isChiefEngineer();
    }

    /**
     * Check if user cannot manage spare parts.
     */
    public function cannotManageSpareParts(): bool
    {
        return ! $this->isChiefEngineer();
    }
}