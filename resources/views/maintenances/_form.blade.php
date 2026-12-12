<div class="row">
    <div class="col-md-6">
        <x-input
            name="maintenance_code"
            label="Kode Pemeliharaan"
            placeholder="Contoh: MNT-2026-006"
            :value="$maintenance->maintenance_code ?? ''"
            required
        />
    </div>
    <div class="col-md-6">
        <x-select
            name="asset_id"
            label="Aset"
            placeholder="-- Pilih Aset --"
            :options="$assets->mapWithKeys(fn ($a) => [$a->id => $a->asset_code . ' - ' . $a->name])"
            :selected="$maintenance->asset_id ?? null"
            required
        />
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <x-input
            type="date"
            name="maintenance_date"
            label="Tanggal Servis"
            :value="isset($maintenance) ? $maintenance->maintenance_date?->format('Y-m-d') : ''"
            required
        />
    </div>
    <div class="col-md-6">
        <x-input
            type="number"
            name="cost"
            label="Estimasi Biaya (Rp)"
            min="0"
            step="0.01"
            :value="$maintenance->cost ?? ''"
            required
        />
    </div>
</div>

<x-textarea
    name="description"
    label="Deskripsi Kerusakan / Tindakan"
    :value="$maintenance->description ?? ''"
    required
/>