<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Vessel;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with('vessel');

        if ($request->filled('search')) {
            $query->where('asset_code', 'like', '%'.$request->search.'%')
                ->orWhere('name', 'like', '%'.$request->search.'%')
                ->orWhere('subsystem', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('criticality')) {
            $query->where('criticality', $request->criticality);
        }

        if ($request->filled('status')) {
            $query->where('service_status', $request->status);
        }

        if ($request->filled('vessel_id')) {
            $query->where('vessel_id', $request->vessel_id);
        }

        $assets = $query->paginate(10);

        $vessels = Vessel::all();

        return view('admin.asset.index', compact('assets', 'vessels'));
    }

    public function create()
    {
        $vessels = Vessel::all();

        return view('admin.asset.create', compact('vessels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vessel_id' => 'required|exists:vessels,id',
            'asset_code' => 'required|string|max:20|unique:assets,asset_code',
            'name' => 'required|string|max:255',
            'subsystem' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'criticality' => 'required|string|in:Low,Medium,High,Critical',
            'service_status' => 'required|string|in:Operational,Out of Service,Under Maintenance',
            'has_meter' => 'boolean',
        ]);

        Asset::create($validated);

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        return view('admin.asset.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $vessels = Vessel::all();

        return view('admin.asset.edit', compact('asset', 'vessels'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'vessel_id' => 'required|exists:vessels,id',
            'asset_code' => 'required|string|max:20|unique:assets,asset_code,'.$asset->id,
            'name' => 'required|string|max:255',
            'subsystem' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'criticality' => 'required|string|in:Low,Medium,High,Critical',
            'service_status' => 'required|string|in:Operational,Out of Service,Under Maintenance',
            'has_meter' => 'boolean',
        ]);

        $asset->update($validated);

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted.');
    }
}
