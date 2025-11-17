<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CRMStage extends Model
{
    protected $table = 'crm_stages';
    protected $fillable = ['title', 'order'];

    public function cards()
    {
        return $this->hasMany(CRMCard::class, 'stage_id', 'id');
    }
}
