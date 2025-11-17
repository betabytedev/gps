<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SessionsMaster extends Model
{
    use SoftDeletes;
    protected $table = 'sessions_master';
    protected $fillable = [
        'startDate',
        'endDate',
        'status',
        'audit',
        'updatedBy',
        'is_delete',
        'created_at',
        'updated_at',
    ];
}
