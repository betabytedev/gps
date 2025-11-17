<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class CRMActivity extends Model
{
    protected $table = 'crm_activities';
    protected $fillable = [
        'type','owner_id','account_id','contact_id','deal_id','subject','notes','due_at','status'
    ];

    public function owner(){ return $this->belongsTo(Employee::class, 'owner_id'); }
    public function account(){ return $this->belongsTo(CRMAccount::class, 'account_id'); }
    public function contact(){ return $this->belongsTo(CRMContact::class, 'contact_id'); }
    public function deal(){ return $this->belongsTo(CRMDeal::class, 'deal_id'); }
}


