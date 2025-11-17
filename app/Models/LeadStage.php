<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadStage extends Model
{
    protected $table = 'lead_stages';
    protected $fillable = ['title', 'order'];

    public function leads()
    {
        return $this->hasMany(Lead::class, 'stage_id', 'id');
    }
}
