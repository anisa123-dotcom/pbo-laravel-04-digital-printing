<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('paper_materials', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan');
            $table->decimal('harga_per_unit', 12, 2);
            $table->decimal('stok_tersedia', 10, 2);
            $table->enum('satuan', ['lembar', 'meter']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paper_materials');
    }
};
