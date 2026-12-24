<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpareMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'spare_id',
        'work_order_id',
        'movement_type',
        'quantity',
        'performed_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function spare()
    {
        return $this->belongsTo(SpareItem::class);
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
