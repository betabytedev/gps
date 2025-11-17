<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallationAssignment extends Model
{
    protected $table = 'installation_assignments';

    protected $fillable = [
        'customer_id',
        'employee_id',
        'product_id',
        'assigned_by',
        'job_number',
        'status',
        'scheduled_at',
        'notes',
    ];

    protected $dates = ['scheduled_at'];

    // relationships
    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class, 'customer_id');
    }

    public function employee()
    {
        return $this->belongsTo(\App\Models\Employee::class, 'employee_id');
    }

    public function assigner()
    {
        return $this->belongsTo(\App\Models\Employee::class, 'assigned_by');
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }
}
