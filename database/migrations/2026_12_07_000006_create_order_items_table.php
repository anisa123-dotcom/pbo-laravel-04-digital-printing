<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('print_products')->onDelete('cascade');
            $table->foreignId('material_id')->constrained('paper_materials')->onDelete('cascade');
            $table->integer('qty');
            $table->decimal('panjang_cm', 8, 2)->nullable();
            $table->decimal('lebar_cm', 8, 2)->nullable();
            $table->string('file_desain')->nullable();
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
