<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_type',
        'target_id',
        'action',
        'change_details',
    ];

    protected $casts = [
        'target_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
