<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerCategory extends Model
{
    // Define the table name
    protected $table = 'customer_category';

    // (Optional) Specify which fields can be mass-assigned
    protected $fillable = [
        'category_name',
        'status',
    ];
}
