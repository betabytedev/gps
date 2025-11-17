<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Leave extends Model
{
   use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'start_date',
        'end_date',
        'reason',
        'status',
        'approved_by',
    ];

    // Employee who requested leave
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Admin who approved/rejected
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approved_by');
    }
}
