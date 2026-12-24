<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vessel;
use Illuminate\Http\Request;

class VesselController extends Controller
{
    public function index(Request $request)
    {
        $query = Vessel::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('home_port', 'like', '%'.$request->search.'%')
                ->orWhere('imo_number', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('home_port')) {
            $query->where('home_port', $request->home_port);
        }

        if ($request->filled('imo')) {
            $query->where('imo_number', $request->imo);
        }

        $vessels = $query->paginate(10);

        return view('admin.vessel.index', compact('vessels'));
    }

    public function create()
    {
        return view('admin.vessel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'home_port' => 'nullable|string|max:100',
            'imo_number' => 'nullable|string|max:50',
            'classification_society' => 'nullable|string|max:100',
        ]);

        Vessel::create($validated);

        return redirect()->route('vessels.index')->with('success', 'Vessel created successfully.');
    }

    public function show(Vessel $vessel)
    {
        $assets = $vessel->assets;

        return view('admin.vessel.show', compact('vessel', 'assets'));
    }

    public function edit(Vessel $vessel)
    {
        return view('admin.vessel.edit', compact('vessel'));
    }

    public function update(Request $request, Vessel $vessel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'home_port' => 'nullable|string|max:100',
            'imo_number' => 'nullable|string|max:50',
            'classification_society' => 'nullable|string|max:100',
        ]);

        $vessel->update($validated);

        return redirect()->route('vessels.index')->with('success', 'Vessel updated successfully.');
    }

    public function destroy(Vessel $vessel)
    {
        $vessel->delete();

        return redirect()->route('vessels.index')->with('success', 'Vessel deleted.');
    }
}
