<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupMaster extends Model
{
       use HasFactory,SoftDeletes;

    // Specify the table name (optional if it follows Laravel's naming convention)
    protected $table = 'group_master';

    // Specify which fields are mass assignable
    protected $fillable = [
        'name',
        'groupCode',
        'headName',
        'type',
        'showVoucher',
        'status',
        'updatedBy',
        'can_change',
        'created_at',
        'updated_at',
    ];

    /**
     * Optional: Define relationship to parent group
     */

    /**
     * Optional: Define relationship to child groups
     */

    public function ledgers()
    {
        return $this->hasMany(LedgerMaster::class, 'groupCode', 'groupCode');
    }

}
