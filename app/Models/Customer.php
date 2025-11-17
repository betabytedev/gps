<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Employee;
use App\Models\Company;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'customer';

    protected $fillable = [
        'name',
        'mobile',
        'alternate_mobile',
        'email',
        'address',
        'gst',
        'pancard',
        'company_id',
        'employee_id',
        'status',
    ];
    protected $dates = ['deleted_at'];

    /**
     * Relationship: Customer belongs to an Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * (Optional) Relationship: If you have a Company model
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
      // user as customer: jobs assigned to them
    public function customerJobs()
    {
        return $this->hasMany(\App\Models\InstallationAssignment::class, 'customer_id');
    }


}
