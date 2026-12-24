<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpareItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SparePartController extends Controller
{
    public function index(Request $request)
    {
        $query = SpareItem::query();

        if ($request->filled('search')) {
            $query->where('spare_code', 'like', '%'.$request->search.'%')
                ->orWhere('description', 'like', '%'.$request->search.'%')
                ->orWhere('unit', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('criticality')) {
            $query->where('current_stock', '<=', $request->criticality);
        }

        if ($request->filled('status')) {
            $query->where('current_stock', '<=', 0);
        }

        $spareItems = $query->paginate(10);
        $lowStockItems = SpareItem::whereColumn('current_stock', '<=', 'reorder_level')->get();
        $outOfStockItems = SpareItem::where('current_stock', '=', 0)->get();

        return view('admin.spare_part.index', compact('spareItems', 'lowStockItems', 'outOfStockItems'));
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
            'current_stock' => 'required|integer|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $validated['reorder_level'] = $validated['reorder_level'] ?? 5;

        SpareItem::create($validated);

        return redirect()->route('spare-parts.index')->with('success', 'Spare part created successfully.');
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
            'current_stock' => 'required|integer|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $validated['reorder_level'] = $validated['reorder_level'] ?? 5;

        $spareItem->update($validated);

        return redirect()->route('spare-parts.index')->with('success', 'Spare part updated successfully.');
    }

    public function destroy(SpareItem $spareItem)
    {
        $spareItem->delete();

        return redirect()->route('spare-parts.index')->with('success', 'Spare part deleted.');
    }

    public function issueStock(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($spareItem->current_stock - $validated['quantity'] < $spareItem->minimum_stock) {
            return back()->with('error', 'Stock cannot go below minimum stock level.');
        }

        DB::transaction(function () use ($validated, $spareItem) {
            $spareItem->current_stock -= $validated['quantity'];
            $spareItem->save();

            $spareItem->spareMovements()->create([
                'movement_type' => 'issue',
                'quantity' => $validated['quantity'],
                'performed_by' => auth()->id(),
            ]);
        });

        $spareItem->refresh();

        return back()->with('success', 'Stock issued successfully. Current stock: '.$spareItem->current_stock);
    }

    public function returnStock(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $spareItem) {
            $spareItem->current_stock += $validated['quantity'];
            $spareItem->save();

            $spareItem->spareMovements()->create([
                'movement_type' => 'return',
                'quantity' => $validated['quantity'],
                'performed_by' => auth()->id(),
            ]);
        });

        $spareItem->refresh();

        return back()->with('success', 'Stock returned successfully. Current stock: '.$spareItem->current_stock);
    }

    public function adjustStock(Request $request, SpareItem $spareItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer',
        ]);

        DB::transaction(function () use ($validated, $spareItem) {
            $spareItem->current_stock += $validated['quantity'];
            $spareItem->save();

            $spareItem->spareMovements()->create([
                'movement_type' => 'adjustment',
                'quantity' => $validated['quantity'],
                'performed_by' => auth()->id(),
            ]);
        });

        $spareItem->refresh();

        return back()->with('success', 'Stock adjusted successfully. Current stock: '.$spareItem->current_stock);
    }

    public function lowStock()
    {
        $spareItems = SpareItem::whereColumn('current_stock', '<=', 'reorder_level')->paginate(10);

        return view('admin.spare_part.low_stock', compact('spareItems'));
    }

    public function outOfStock()
    {
        $spareItems = SpareItem::where('current_stock', '=', 0)->paginate(10);

        return view('admin.spare_part.out_of_stock', compact('spareItems'));
    }
}
