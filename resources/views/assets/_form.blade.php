<div class="row">
    <div class="col-md-6">
        <x-input
            name="asset_code"
            label="Kode Aset"
            placeholder="Contoh: AST-2026-006"
            :value="$asset->asset_code ?? ''"
            required
        />
    </div>
    <div class="col-md-6">
        <x-input
            name="name"
            label="Nama Barang"
            placeholder="Contoh: Laptop Dell Latitude"
            :value="$asset->name ?? ''"
            required
        />
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <x-select
            name="category_id"
            label="Kategori"
            placeholder="-- Pilih Kategori --"
            :options="$categories->pluck('name', 'id')"
            :selected="$asset->category_id ?? null"
            required
        />
    </div>
    <div class="col-md-4">
        <x-select
            name="location_id"
            label="Lokasi"
            placeholder="-- Pilih Lokasi --"
            :options="$locations->pluck('name', 'id')"
            :selected="$asset->location_id ?? null"
            required
        />
    </div>
    <div class="col-md-4">
        <x-select
            name="supplier_id"
            label="Supplier"
            placeholder="-- Pilih Supplier --"
            :options="$suppliers->pluck('name', 'id')"
            :selected="$asset->supplier_id ?? null"
            required
        />
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <x-input
            type="date"
            name="purchase_date"
            label="Tanggal Pengadaan"
            :value="isset($asset) ? $asset->purchase_date?->format('Y-m-d') : ''"
            required
        />
    </div>
    <div class="col-md-4">
        <x-input
            type="number"
            name="purchase_price"
            label="Harga Beli (Rp)"
            min="0"
            step="0.01"
            :value="$asset->purchase_price ?? ''"
            required
        />
    </div>
    <div class="col-md-4">
        <x-select
            name="condition"
            label="Kondisi"
            placeholder="-- Pilih Kondisi --"
            :options="['Baik' => 'Baik', 'Rusak Ringan' => 'Rusak Ringan', 'Rusak Berat' => 'Rusak Berat']"
            :selected="$asset->condition ?? null"
            required
        />
    </div>
</div>