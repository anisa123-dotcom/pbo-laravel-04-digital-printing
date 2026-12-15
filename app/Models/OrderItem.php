<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'material_id', 'qty',
        'panjang_cm', 'lebar_cm', 'file_desain', 'subtotal'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(PrintProduct::class, 'product_id');
    }

    public function material()
    {
        return $this->belongsTo(PaperMaterial::class, 'material_id');
    }
}
