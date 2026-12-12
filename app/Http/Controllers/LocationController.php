<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'building' => 'required|string|max:255',
            'floor' => 'nullable|string|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama lokasi wajib diisi.',
            'name.max' => 'Nama lokasi maksimal 255 karakter.',
            'building.required' => 'Gedung wajib diisi.',
            'building.max' => 'Nama gedung maksimal 255 karakter.',
            'floor.max' => 'Lantai maksimal 255 karakter.',
        ];
    }

    public function index()
    {
        $locations = Location::withCount('assets')->latest()->paginate(10);
        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        Location::create($validated);

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function show(Location $location)
    {
        $location->load('assets.category');
        return view('locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $location->update($validated);

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}