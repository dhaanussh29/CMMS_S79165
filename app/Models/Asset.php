<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'vessel_id',
        'asset_code',
        'name',
        'subsystem',
        'location',
        'criticality',
        'service_status',
        'has_meter',
    ];

    protected $casts = [
        'criticality' => 'string',
        'has_meter' => 'boolean',
        'service_status' => 'string',
    ];

    public function vessel()
    {
        return $this->belongsTo(Vessel::class);
    }

    public function maintenancePlans()
    {
        return $this->hasMany(MaintenancePlan::class)->where('is_active', true);
    }

    public function meterReadings()
    {
        return $this->hasMany(MeterReading::class)->latest();
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function scopeOperational($query)
    {
        return $query->where('service_status', 'Operational');
    }

    public function scopeBySubsystem($query, $subsystem)
    {
        return $query->where('subsystem', $subsystem);
    }

    public function scopeCritical($query)
    {
        return $query->where('criticality', 'High');
    }
}
