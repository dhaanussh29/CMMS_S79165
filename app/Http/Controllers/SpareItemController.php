<?php

namespace App\Http\Controllers;

use App\Models\SpareItem;
use Illuminate\Http\Request;

class SpareItemController extends Controller
{
    public function index()
    {
        $spareItems = SpareItem::with(['spareMovements' => function ($query) {
            $query->latest();
        }])->get();

        return view('admin.spare_part.index', compact('spareItems'));
    }

    public function create()
    {
        return view('admin.spare_part.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'spare_code' => 'required|string|max:20|unique:spare_items,spare_code',
            'description' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'current_stock' => 'required|integer|default:0',
            'reorder_level' => 'integer|default:5',
            'minimum_stock' => 'integer|default:0',
        ]);

        SpareItem::create($validated);

        return redirect()->route('spare-items.index')->with('success', 'Spare item created successfully.');
    }

    public function show(SpareItem $spareItem)
    {
        return view('admin.spare_part.show', compact('spareItem'));
    }

    public function edit(SpareItem $spareItem)
    {
        return view('admin.spare_part.edit', compact('spareItem'));
    }

    public function update(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'spare_code' => 'required|string|max:20|unique:spare_items,spare_code,'.$spareItem->id,
            'description' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'current_stock' => 'required|integer|default:0',
            'reorder_level' => 'integer|default:5',
            'minimum_stock' => 'integer|default:0',
        ]);

        $spareItem->update($validated);

        return redirect()->route('spare-items.index')->with('success', 'Spare item updated successfully.');
    }

    public function destroy(SpareItem $spareItem)
    {
        $spareItem->delete();

        return redirect()->route('spare-items.index')->with('success', 'Spare item deleted.');
    }

    public function issueStock(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($spareItem->current_stock - $validated['quantity'] < $spareItem->minimum_stock) {
            return back()->with('error', 'Stock cannot go below minimum stock level.');
        }

        $spareItem->current_stock -= $validated['quantity'];
        $spareItem->save();

        $spareItem->spareMovements()->create([
            'movement_type' => 'issue',
            'quantity' => $validated['quantity'],
            'performed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Stock issued successfully. Current stock: '.$spareItem->current_stock);
    }

    public function returnStock(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $spareItem->current_stock += $validated['quantity'];
        $spareItem->save();

        $spareItem->spareMovements()->create([
            'movement_type' => 'return',
            'quantity' => $validated['quantity'],
            'performed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Stock returned successfully. Current stock: '.$spareItem->current_stock);
    }

    public function adjustStock(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer',
        ]);

        $spareItem->current_stock += $validated['quantity'];
        $spareItem->save();

        $spareItem->spareMovements()->create([
            'movement_type' => 'adjustment',
            'quantity' => $validated['quantity'],
            'performed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Stock adjusted successfully. Current stock: '.$spareItem->current_stock);
    }

    public function lowStock()
    {
        $spareItems = SpareItem::where('current_stock', '<=', 'reorder_level')->get();

        return view('admin.spare_part.low_stock', compact('spareItems'));
    }

    public function outOfStock()
    {
        $spareItems = SpareItem::where('current_stock', '=', 0)->get();

        return view('admin.spare_part.out_of_stock', compact('spareItems'));
    }
}
