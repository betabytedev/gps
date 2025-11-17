<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
         use HasFactory, SoftDeletes;
    protected $table = 'vehicles';

    protected $fillable = [
        'vehicle_number',
        'vehicle_type',
        'billing_date',
        'rc_upload',
        'insurance_expiry',
        'route_area',
        'fuel_type',
        'status',
    ];
    protected $dates = ['deleted_at'];
}
