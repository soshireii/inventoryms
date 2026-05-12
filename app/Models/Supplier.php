<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'fname',
        'lname',
        'contact',
        'email',
    ];
    public function products() {
        return $this->hasMany(Product::class);
    }
}
