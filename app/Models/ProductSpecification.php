<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ProductSpecification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'key',
        'value',
        'sort_order',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
