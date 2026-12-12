<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\Maintenance;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 2 User
        $admin = User::create([
            'name' => 'Admin SIMASET',
            'email' => 'admin@simaset.test',
            'password' => Hash::make('password'),
        ]);

        $petugas = User::create([
            'name' => 'Petugas Inventaris',
            'email' => 'petugas@simaset.test',
            'password' => Hash::make('password'),
        ]);

        // 4 Kategori
        $categories = [];
        foreach (['Elektronik', 'Kendaraan', 'Furniture', 'Alat Laboratorium'] as $name) {
            $categories[] = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => 'Kategori aset ' . $name,
            ]);
        }

        // 4 Lokasi
        $locations = [
            Location::create(['name' => 'Lab Komputer 1', 'building' => 'Gedung A', 'floor' => 'Lantai 2']),
            Location::create(['name' => 'Ruang Dosen', 'building' => 'Gedung B', 'floor' => 'Lantai 1']),
            Location::create(['name' => 'Gedung A R.201', 'building' => 'Gedung A', 'floor' => 'Lantai 2']),
            Location::create(['name' => 'Gudang Utama', 'building' => 'Gedung C', 'floor' => null]),
        ];

        // 4 Supplier
        $suppliers = [
            Supplier::create(['name' => 'PT Maju Jaya Teknologi', 'contact_person' => 'Budi Santoso', 'phone' => '081234567801', 'address' => 'Jl. Gatot Subroto No. 10, Medan']),
            Supplier::create(['name' => 'CV Sumber Furniture', 'contact_person' => 'Siti Aminah', 'phone' => '081234567802', 'address' => 'Jl. Sisingamangaraja No. 25, Medan']),
            Supplier::create(['name' => 'PT Auto Prima', 'contact_person' => 'Rudi Hartono', 'phone' => '081234567803', 'address' => 'Jl. Putri Hijau No. 5, Medan']),
            Supplier::create(['name' => 'UD Lab Sains', 'contact_person' => 'Dewi Lestari', 'phone' => '081234567804', 'address' => 'Jl. Gajah Mada No. 18, Medan']),
        ];

        // 5 Aset
        $assets = [
            Asset::create([
                'asset_code' => 'AST-2026-001', 'name' => 'Laptop Dell Latitude',
                'category_id' => $categories[0]->id, 'location_id' => $locations[0]->id, 'supplier_id' => $suppliers[0]->id,
                'purchase_date' => '2026-01-10', 'purchase_price' => 12500000, 'condition' => 'Baik',
            ]),
            Asset::create([
                'asset_code' => 'AST-2026-002', 'name' => 'Proyektor Epson',
                'category_id' => $categories[0]->id, 'location_id' => $locations[2]->id, 'supplier_id' => $suppliers[0]->id,
                'purchase_date' => '2026-02-05', 'purchase_price' => 6800000, 'condition' => 'Rusak Ringan',
            ]),
            Asset::create([
                'asset_code' => 'AST-2026-003', 'name' => 'Mobil Operasional Avanza',
                'category_id' => $categories[1]->id, 'location_id' => $locations[3]->id, 'supplier_id' => $suppliers[2]->id,
                'purchase_date' => '2025-11-20', 'purchase_price' => 235000000, 'condition' => 'Baik',
            ]),
            Asset::create([
                'asset_code' => 'AST-2026-004', 'name' => 'Meja Kerja Dosen',
                'category_id' => $categories[2]->id, 'location_id' => $locations[1]->id, 'supplier_id' => $suppliers[1]->id,
                'purchase_date' => '2026-03-15', 'purchase_price' => 1850000, 'condition' => 'Baik',
            ]),
            Asset::create([
                'asset_code' => 'AST-2026-005', 'name' => 'Mikroskop Binokuler',
                'category_id' => $categories[3]->id, 'location_id' => $locations[0]->id, 'supplier_id' => $suppliers[3]->id,
                'purchase_date' => '2026-04-01', 'purchase_price' => 9400000, 'condition' => 'Rusak Berat',
            ]),
        ];

        // 5 Pemeliharaan
        $maintenances = [
            ['MNT-2026-001', $assets[0], $admin, '2026-05-02', 350000, 'Penggantian thermal paste dan pembersihan kipas.'],
            ['MNT-2026-002', $assets[1], $petugas, '2026-05-10', 750000, 'Penggantian lampu proyektor.'],
            ['MNT-2026-003', $assets[2], $admin, '2026-06-01', 1200000, 'Servis berkala dan ganti oli mesin.'],
            ['MNT-2026-004', $assets[4], $petugas, '2026-06-15', 2500000, 'Perbaikan lensa objektif yang retak.'],
            ['MNT-2026-005', $assets[3], $admin, '2026-07-03', 150000, 'Perbaikan engsel laci meja.'],
        ];

        foreach ($maintenances as [$code, $asset, $user, $date, $cost, $desc]) {
            Maintenance::create([
                'maintenance_code' => $code,
                'asset_id' => $asset->id,
                'user_id' => $user->id,
                'maintenance_date' => $date,
                'cost' => $cost,
                'description' => $desc,
            ]);
        }
    }
}