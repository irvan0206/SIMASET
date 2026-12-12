<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'asset_code', 'name', 'category_id', 'location_id', 'supplier_id',
        'purchase_date', 'purchase_price', 'condition',
    ];

    protected $casts = [
    'purchase_date' => 'date',
];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}