<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeterReading extends Model
{
    protected $fillable = [
        'asset_id',
        'cumulative_hours',
        'reading_date',
        'recorded_by',
    ];

    protected $casts = [
        'cumulative_hours' => 'float',
        'reading_date' => 'date',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
