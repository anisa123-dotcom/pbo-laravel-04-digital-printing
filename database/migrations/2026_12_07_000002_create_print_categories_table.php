<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('print_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->enum('tipe_kalkulasi', ['offset', 'large_format', 'digital']);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('print_categories');
    }
};
