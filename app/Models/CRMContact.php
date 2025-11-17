<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class CRMContact extends Model
{
    protected $table = 'crm_contacts';
    protected $fillable = [
        'account_id','first_name','last_name','email','phone','title','owner_id'
    ];

    public function owner(){ return $this->belongsTo(Employee::class, 'owner_id'); }
    public function account(){ return $this->belongsTo(CRMAccount::class, 'account_id'); }
}


