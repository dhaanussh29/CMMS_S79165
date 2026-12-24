<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpareItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'spare_code',
        'description',
        'unit',
        'current_stock',
        'reorder_level',
        'minimum_stock',
    ];

    protected $casts = [
        'current_stock' => 'integer',
        'reorder_level' => 'integer',
        'minimum_stock' => 'integer',
    ];

    public function spareMovements()
    {
        return $this->hasMany(SpareMovement::class, 'spare_id');
    }

    public function issueStock($quantity, $user)
    {
        if ($this->current_stock - $quantity < $this->minimum_stock) {
            return false;
        }

        $this->current_stock -= $quantity;
        $this->save();

        $this->spareMovements()->create([
            'spare_id' => $this->id,
            'movement_type' => 'issue',
            'quantity' => $quantity,
            'performed_by' => $user->id,
        ]);

        return true;
    }

    public function returnStock($quantity, $user)
    {
        $this->current_stock += $quantity;
        $this->save();

        $this->spareMovements()->create([
            'spare_id' => $this->id,
            'movement_type' => 'return',
            'quantity' => $quantity,
            'performed_by' => $user->id,
        ]);

        return true;
    }

    public function adjustStock($quantity, $user)
    {
        $this->current_stock += $quantity;
        $this->save();

        $this->spareMovements()->create([
            'spare_id' => $this->id,
            'movement_type' => 'adjustment',
            'quantity' => $quantity,
            'performed_by' => $user->id,
        ]);

        return true;
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->reorder_level;
    }

    public function getStockStatus()
    {
        if ($this->current_stock <= 0) {
            return 'out of stock';
        }
        if ($this->current_stock <= $this->reorder_level) {
            return 'low stock';
        }

        return 'adequate stock';
    }
}
