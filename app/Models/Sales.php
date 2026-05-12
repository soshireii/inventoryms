<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'product_id',
        'supplier_id',
        'quantity',
        'total_sales',
    ];
    public function product() {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
