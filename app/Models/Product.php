<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'category',
        'supplier_id',
        'stock',
        'price',
    ];
    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
