<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LedgerMaster extends Model
{
     use HasFactory,SoftDeletes;

    // Specify the table name (optional if following Laravel conventions)
    protected $table = 'ledger_master';

    // Fields that are mass assignable
    protected $fillable = [
        "serialNo",
        "name",
        "groupCode",
        "ledgerCode",
        "type",
        "reference_id",
        "openingAmount",
        "openingType",
        "can_change",
        "status",
        "updatedBy",
        "is_delete",
        "created_at",
        "updated_at",
    ];

    /**
     * Relationship: Ledger belongs to a GroupMaster
     */
    public function group()
    {
        return $this->belongsTo(GroupMaster::class, 'groupCode', 'groupCode');
    }
}
