<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sim extends Model
{
     use SoftDeletes,HasFactory;

    protected $table = 'sim';

    protected $fillable = [
        'sim_number',
        'operator_name',
        'imei_number',
        'activation_date',
        'expiry_date',
        'status',
    ];

    protected $dates = [
        'activation_date',
        'expiry_date',
        'deleted_at',
    ];
}
