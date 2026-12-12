<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\Supplier;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'asset_code' => 'required|string|max:50|unique:assets,asset_code' . ($id ? ',' . $id : ''),
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'condition' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ];
    }

    private function messages(): array
    {
        return [
            'asset_code.required' => 'Kode aset wajib diisi.',
            'asset_code.unique' => 'Kode aset sudah digunakan.',
            'asset_code.max' => 'Kode aset maksimal 50 karakter.',
            'name.required' => 'Nama barang wajib diisi.',
            'name.max' => 'Nama barang maksimal 255 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'location_id.required' => 'Lokasi wajib dipilih.',
            'location_id.exists' => 'Lokasi tidak valid.',
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier tidak valid.',
            'purchase_date.required' => 'Tanggal pengadaan wajib diisi.',
            'purchase_date.date' => 'Format tanggal tidak valid.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric' => 'Harga beli harus berupa angka.',
            'purchase_price.min' => 'Harga beli tidak boleh kurang dari 0.',
            'condition.required' => 'Kondisi wajib dipilih.',
            'condition.in' => 'Kondisi tidak valid.',
        ];
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ];
    }

    public function index()
    {
        $assets = Asset::with(['category', 'location', 'supplier'])->latest()->paginate(10);
        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        return view('assets.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        Asset::create($validated);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['category', 'location', 'supplier', 'maintenances.user']);
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', array_merge(['asset' => $asset], $this->formData()));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate($this->rules($asset->id), $this->messages());
        $asset->update($validated);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }
}