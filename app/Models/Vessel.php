<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'home_port',
        'imo_number',
        'classification_society',
    ];

    protected $casts = [
        'imo_number' => 'string',
        'classification_society' => 'string',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class)->latest();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
