<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('print_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('print_categories')->onDelete('cascade');
            $table->string('nama_produk');
            $table->decimal('harga_dasar', 12, 2)->default(0);
            $table->integer('minimal_order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('print_products');
    }
};
