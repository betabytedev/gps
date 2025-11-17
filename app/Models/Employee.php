<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Employee extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'name',
        'company_id',
        'code',
        'password',
        'mobile_number',
        'email',
        'aadhar_pan_upload',
        'kpi_target',
        'reporting_manager',
        'role_id',
        'created_at',
    ];
    protected $dates = ['deleted_at'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function assignedJobs()
    {
        return $this->hasMany(\App\Models\InstallationAssignment::class, 'employee_id');
    }


}
