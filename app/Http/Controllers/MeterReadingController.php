<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MeterReading;
use Illuminate\Http\Request;

class MeterReadingController extends Controller
{
    public function index()
    {
        $readings = MeterReading::with(['asset.vessel', 'user'])->latest('reading_date')->get();

        return view('admin.meter_reading.index', compact('readings'));
    }

    public function create()
    {
        $assets = Asset::where('has_meter', true)->with('vessel')->get();
        $lastReading = MeterReading::with('asset')->latest('reading_date')->first();

        return view('admin.meter_reading.create', compact('assets', 'lastReading'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'cumulative_hours' => 'required|numeric|min:0',
            'reading_date' => 'required|date',
        ]);

        // Validate that reading cannot decrease below previous cumulative reading
        $asset = Asset::find($validated['asset_id']);
        $lastReading = $asset->meterReadings()->latest()->first();

        if ($lastReading && $validated['cumulative_hours'] < $lastReading->cumulative_hours) {
            return back()->withInput()->withErrors([
                'cumulative_hours' => 'Reading cannot be lower than the previous cumulative reading of '.$lastReading->cumulative_hours.'h.',
            ]);
        }

        $validated['recorded_by'] = auth()->id();

        MeterReading::create($validated);

        return back()->with('success', 'Meter reading recorded successfully.');
    }

    public function show(MeterReading $meterReading)
    {
        return view('admin.meter_reading.show', compact('meterReading'));
    }

    public function edit(MeterReading $meterReading)
    {
        $assets = Asset::where('has_meter', true)->get();

        return view('admin.meter_reading.edit', compact('meterReading', 'assets'));
    }

    public function update(Request $request, MeterReading $meterReading)
    {
        $validated = $request->validate([
            'asset_id' => 'sometimes|required|exists:assets,id',
            'cumulative_hours' => 'sometimes|required|numeric|min:0',
            'reading_date' => 'sometimes|required|date',
        ]);

        // Validate that reading cannot decrease below previous cumulative reading
        $asset = Asset::find($validated['asset_id'] ?? $meterReading->asset_id);
        $lastReading = $asset->meterReadings()->where('id', '!=', $meterReading->id)->latest()->first();
        $newHours = $validated['cumulative_hours'] ?? $meterReading->cumulative_hours;

        if ($lastReading && $newHours < $lastReading->cumulative_hours) {
            return back()->withInput()->withErrors([
                'cumulative_hours' => 'Reading cannot be lower than the previous cumulative reading of '.$lastReading->cumulative_hours.'h.',
            ]);
        }

        if (array_key_exists('asset_id', $validated)) {
            $meterReading->asset_id = $validated['asset_id'];
        }
        if (array_key_exists('cumulative_hours', $validated)) {
            $meterReading->cumulative_hours = $validated['cumulative_hours'];
        }
        if (array_key_exists('reading_date', $validated)) {
            $meterReading->reading_date = $validated['reading_date'];
        }

        $meterReading->save();

        return back()->with('success', 'Meter reading updated successfully.');
    }

    public function destroy(MeterReading $meterReading)
    {
        //
    }
}
