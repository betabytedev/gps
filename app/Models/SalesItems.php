<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class SalesItems extends Model
{
    use SoftDeletes;
    protected $table='sale_items';
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'code',
        'price',
        'tax_percent',
        'line_total',
        'discount_percent'
    ];

    protected $dates = ['deleted_at'];

    // Relationship
    public function product()
    {
        return $this->belongsTo(Products::class);
    }

    // 🔹 Accessors
    public function getPriceFormattedAttribute()
    {
        return number_format($this->price, 2);
    }

    public function getSubtotalFormattedAttribute()
    {
        return number_format($this->subtotal, 2);
    }

}
