<?php

namespace App\Models;

use App\Models\Company as AdminCompany;
use App\Models\GeneralLedgers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Purchase extends Model
{

    use SoftDeletes;
    protected $fillable = [
        'company_id', 'invoice_no', 'purchase_date',
        'subtotal', 'tax_amount', 'discount_amount',
        'other_charges', 'round_off', 'grand_total',
        'paid_amount', 'due_amount'
    ];

    public function company()
    {
        return $this->belongsTo(AdminCompany::class, 'company_id');
    }

    public function items()
    {
        return $this->hasMany(PurchaseItems::class, 'purchase_id','id');
    }

    public function payments()
    {
        return $this->hasMany(GeneralLedgers::class, 'reference_no','id')
                    ->where('form_name', 'Purchase');
    }

}

