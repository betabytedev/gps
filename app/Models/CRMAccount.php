<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class CRMAccount extends Model
{
    protected $table = 'crm_accounts';
    protected $fillable = [
        'name','domain','phone','website','billing_address','shipping_address','owner_id'
    ];

    public function owner(){ return $this->belongsTo(Employee::class, 'owner_id'); }
    public function contacts(){ return $this->hasMany(CRMContact::class, 'account_id'); }
    public function deals(){ return $this->hasMany(CRMDeal::class, 'account_id'); }
}


