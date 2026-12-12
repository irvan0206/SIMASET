<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'maintenance_code' => 'required|string|max:50|unique:maintenances,maintenance_code' . ($id ? ',' . $id : ''),
            'asset_id' => 'required|exists:assets,id',
            'maintenance_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'required|string',
        ];
    }

    private function messages(): array
    {
        return [
            'maintenance_code.required' => 'Kode pemeliharaan wajib diisi.',
            'maintenance_code.unique' => 'Kode pemeliharaan sudah digunakan.',
            'maintenance_code.max' => 'Kode pemeliharaan maksimal 50 karakter.',
            'asset_id.required' => 'Aset wajib dipilih.',
            'asset_id.exists' => 'Aset tidak valid.',
            'maintenance_date.required' => 'Tanggal servis wajib diisi.',
            'maintenance_date.date' => 'Format tanggal tidak valid.',
            'cost.required' => 'Biaya servis wajib diisi.',
            'cost.numeric' => 'Biaya servis harus berupa angka.',
            'cost.min' => 'Biaya servis tidak boleh kurang dari 0.',
            'description.required' => 'Deskripsi wajib diisi.',
        ];
    }

    public function index()
    {
        $maintenances = Maintenance::with(['asset', 'user'])->latest('maintenance_date')->paginate(10);
        return view('maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $assets = Asset::orderBy('name')->get();
        return view('maintenances.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $validated['user_id'] = Auth::id();
        Maintenance::create($validated);

        return redirect()->route('maintenances.index')->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load(['asset', 'user']);
        return view('maintenances.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance)
    {
        $assets = Asset::orderBy('name')->get();
        return view('maintenances.edit', compact('maintenance', 'assets'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $validated = $request->validate($this->rules($maintenance->id), $this->messages());
        $maintenance->update($validated);

        return redirect()->route('maintenances.index')->with('success', 'Data pemeliharaan berhasil diperbarui.');
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenances.index')->with('success', 'Data pemeliharaan berhasil dihapus.');
    }
}