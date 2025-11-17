<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory;
    protected $table= 'company';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'type',
        'address',
        'pincode',
        'person_name',
        'contact_number',
        'parent_id',
        'account_holder_name',
        'account_number',
        'bank_name',
        'ifsc_code',
        'branch_name',
        'status',
    ];

    // Optional: define relationships
    public function parent()
    {
        return $this->belongsTo(Company::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Company::class, 'parent_id');
    }
}
