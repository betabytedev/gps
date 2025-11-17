<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class CRMDeal extends Model
{
    protected $table = 'crm_deals';
    protected $fillable = [
        'account_id','contact_id','name','stage_id','amount','close_date','owner_id'
    ];

    public function owner(){ return $this->belongsTo(Employee::class, 'owner_id'); }
    public function account(){ return $this->belongsTo(CRMAccount::class, 'account_id'); }
    public function contact(){ return $this->belongsTo(CRMContact::class, 'contact_id'); }
    public function stage(){ return $this->belongsTo(CRMStage::class, 'stage_id'); }
}


