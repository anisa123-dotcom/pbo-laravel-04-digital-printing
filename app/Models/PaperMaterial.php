<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaperMaterial extends Model
{
    protected $fillable = ['nama_bahan', 'harga_per_unit', 'stok_tersedia', 'satuan'];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'material_id');
    }
}
