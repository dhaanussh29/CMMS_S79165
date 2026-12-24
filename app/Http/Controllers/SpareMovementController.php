<?php

namespace App\Http\Controllers;

use App\Models\SpareItem;
use App\Models\SpareMovement;
use Illuminate\Http\Request;

class SpareMovementController extends Controller
{
    public function index()
    {
        $movements = SpareMovement::with(['spare', 'workOrder', 'performedBy'])->latest()->get();

        return view('admin.spare_movement.index', compact('movements'));
    }

    public function create()
    {
        return view('admin.spare_movement.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'spare_id' => 'required|exists:spare_items,id',
            'work_order_id' => 'nullable|exists:work_orders,id',
            'movement_type' => 'required|in:issue,return,adjustment',
            'quantity' => 'required|integer|min:1',
        ]);

        $spareItem = SpareItem::find($validated['spare_id']);

        if ($validated['movement_type'] === 'issue') {
            if ($spareItem->current_stock - $validated['quantity'] < $spareItem->minimum_stock) {
                return back()->with('error', 'Stock cannot go below minimum stock level.');
            }
            $spareItem->current_stock -= $validated['quantity'];
            $spareItem->save();
        } elseif ($validated['movement_type'] === 'return') {
            $spareItem->current_stock += $validated['quantity'];
            $spareItem->save();
        } elseif ($validated['movement_type'] === 'adjustment') {
            $spareItem->current_stock += $validated['quantity'];
            $spareItem->save();
        }

        $spareItem->spareMovements()->create([
            'movement_type' => $validated['movement_type'],
            'quantity' => $validated['quantity'],
            'performed_by' => auth()->id(),
            'work_order_id' => $validated['work_order_id'],
        ]);

        return back()->with('success', 'Movement recorded successfully.');
    }

    public function show(SpareMovement $spareMovement)
    {
        return view('admin.spare_movement.show', compact('spareMovement'));
    }

    public function edit(SpareMovement $spareMovement)
    {
        return view('admin.spare_movement.edit', compact('spareMovement'));
    }

    public function update(Request $request, SpareMovement $spareMovement)
    {
        $validated = $request->validate([
            'movement_type' => 'sometimes|required|in:issue,return,adjustment',
            'quantity' => 'sometimes|required|integer|min:1',
        ]);

        $spareItem = SpareItem::find($spareMovement->spare_id);

        if ($validated['movement_type'] === 'issue') {
            if ($spareItem->current_stock - $validated['quantity'] < $spareItem->minimum_stock) {
                return back()->with('error', 'Stock cannot go below minimum stock level.');
            }
            $spareItem->current_stock -= $validated['quantity'];
        } elseif ($validated['movement_type'] === 'return') {
            $spareItem->current_stock += $validated['quantity'];
        } elseif ($validated['movement_type'] === 'adjustment') {
            $spareItem->current_stock += $validated['quantity'];
        }

        $spareItem->save();

        return back()->with('success', 'Movement updated successfully.');
    }

    public function destroy(SpareMovement $spareMovement)
    {
        $spareItem = SpareItem::find($spareMovement->spare_id);

        // Reverse the movement
        if ($spareMovement->movement_type === 'issue') {
            $spareItem->current_stock += $spareMovement->quantity;
        } elseif ($spareMovement->movement_type === 'return') {
            if ($spareItem->current_stock >= $spareMovement->quantity) {
                $spareItem->current_stock -= $spareMovement->quantity;
            }
        }

        $spareItem->save();

        $spareMovement->delete();

        return back()->with('success', 'Movement reversed successfully.');
    }
}
