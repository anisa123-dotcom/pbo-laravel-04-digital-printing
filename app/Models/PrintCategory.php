<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrintCategory extends Model
{
    protected $fillable = ['nama_kategori', 'tipe_kalkulasi', 'deskripsi'];

    public function products()
    {
        return $this->hasMany(PrintProduct::class, 'category_id');
    }
}
