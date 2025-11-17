<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CRMCard extends Model
{
   use SoftDeletes;

    protected $table = 'crm_cards';

    protected $fillable = [
        'title',
        'description',
        'employee_id',
        'stage_id',
        'tags',
        'file_path',
        'revenue',
        'deadline_date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function stage()
    {
        return $this->belongsTo(CRMStage::class,'stage_id','id');
    }
}
