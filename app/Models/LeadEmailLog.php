<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadEmailLog extends Model
{
    protected $fillable = [
        'lead_id', 'email_template_id', 'to_email', 'status', 'error', 'sent_at'
    ];
}


