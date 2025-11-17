<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['url', 'label','role_ids'];

    protected $casts = [
        'role_ids' => 'array',
    ];
}
