<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductsModel extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'product_name',
        'description',
        'quantity',
        'price',
        'discount',
        'stock',
        'image',
        'status',
    ];
}
