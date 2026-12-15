<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrintProduct extends Model
{
    protected $fillable = ['category_id', 'nama_produk', 'harga_dasar', 'minimal_order'];

    public function category()
    {
        return $this->belongsTo(PrintCategory::class, 'category_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }
}
