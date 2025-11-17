<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneralLedgers extends Model
{
   use SoftDeletes;

    protected $table = 'general_ledgers';

    protected $fillable = [
        'serialNo',
        'txn_date',
        'customer_id',
        'customer_no',
        'group_code',
        'ledger_code',
        'form_name',
        'reference_no',
        'txn_type',
        'txn_amount',
        'entryMode',
        'narration',
        'updatedBy',
        'financial_Id',
        'branch_Id',
    ];

}
