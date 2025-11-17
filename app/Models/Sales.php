<?php

namespace App\Models;

use App\Models\Company;
use App\Models\GeneralLedgers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sales extends Model
{
    use SoftDeletes;
    protected $table='sales';
    protected $fillable = [
        'company_id', 'invoice_no', 'sale_date',
        'subtotal', 'tax_amount', 'discount_amount',
        'other_charges', 'round_off', 'grand_total',
        'paid_amount', 'due_amount'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function items()
    {
        return $this->hasMany(SalesItems::class, 'sale_id','id');
    }

    public function payments()
    {
        return $this->hasMany(GeneralLedgers::class, 'reference_no','id')
                    ->where('form_name', 'Sale');
    }
}
