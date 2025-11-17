<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'employee_id',
        'stage_id',
        'source',
        'expected_value',
        'follow_up_on',
        'notes',
        'converted_at',
        'converted_by',
        'converted_account_id',
        'converted_contact_id',
        'converted_deal_id',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function stage()
    {
        return $this->belongsTo(CRMStage::class, 'stage_id', 'id');
    }

    public function convertedAccount(){ return $this->belongsTo(CRMAccount::class, 'converted_account_id'); }
    public function convertedContact(){ return $this->belongsTo(CRMContact::class, 'converted_contact_id'); }
    public function convertedDeal(){ return $this->belongsTo(CRMDeal::class, 'converted_deal_id'); }
}


