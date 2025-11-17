<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
class Payments extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'purchase_id',
        'amount',
        'payment_method',
        'payment_date'
    ];

    protected $dates = ['payment_date', 'deleted_at'];

    // Relationship
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    // 🔹 Accessors
    public function getAmountFormattedAttribute()
    {
        return number_format($this->amount, 2);
    }

    public function getPaymentDateFormattedAttribute()
    {
        return $this->payment_date ? Carbon::parse($this->payment_date)->format('d-M-Y') : null;
    }
}


