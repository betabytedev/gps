<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appraisal extends Model
{
     use HasFactory;

    protected $fillable = [
        'employee_id',
        'title',
        'notes',
        'rating',
        'appraisal_date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
