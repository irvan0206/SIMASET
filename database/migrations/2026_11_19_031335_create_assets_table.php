<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('assets', function (Blueprint $table) {
    $table->id();
    $table->string('asset_code')->unique();
    $table->string('name');
    $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
    $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
    $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
    $table->date('purchase_date');
    $table->decimal('purchase_price', 12, 2)->unsigned();
    $table->enum('condition', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
