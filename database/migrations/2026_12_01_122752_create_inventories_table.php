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
    Schema::create('inventories', function (Blueprint $table) {
        $table->id();
        $table->string('code', 50)->unique();
        $table->string('name');
        $table->foreignId('category_id')->constrained()->restrictOnDelete();
        $table->foreignId('location_id')->constrained()->restrictOnDelete();
        $table->text('description')->nullable();
        $table->unsignedInteger('quantity');
        $table->unsignedInteger('available_quantity');
        $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat', 'dalam_perbaikan'])
              ->default('baik');
        $table->string('photo')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
