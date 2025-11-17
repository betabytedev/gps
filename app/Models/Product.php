<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
     use HasFactory;

    // Table name (optional if following Laravel convention)
    protected $table = 'products';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'description',
        'code',
        'category_id',
        'price',
        'tax',
        'discount',
        'status',
    ];

    /**
     * Relationships
     */

    // Product belongs to a Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Product belongs to a Vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Product belongs to a Category
    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    // Product belongs to a Sim
    public function sim()
    {
        return $this->belongsTo(Sim::class);
    }
}
