<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Ticket extends Model
{
     protected $fillable = [
        'ticket_number','customer_id','source','subject','description',
        'priority','status','assigned_to','assigned_at','metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // relations
    public function customer() { return $this->belongsTo(Customer::class, 'customer_id'); }
    public function assignee() { return $this->belongsTo(Employee::class, 'assigned_to'); }
    public function comments() { return $this->hasMany(TicketComment::class); }

    // boot to auto-generate ticket number
    protected static function booted()
    {
        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = static::generateTicketNumber();
            }
        });
    }

    public static function generateTicketNumber()
    {
        // Format: TCK-YYYYMMDD-0001
        $date = Carbon::now()->format('Ymd');
        $prefix = 'TCK-' . $date . '-';
        $last = static::where('ticket_number', 'like', $prefix.'%')->latest('id')->value('ticket_number');

        if (!$last) {
            return $prefix . str_pad(1, 4, '0', STR_PAD_LEFT);
        }

        $lastNum = (int) substr($last, strrpos($last, '-') + 1);
        return $prefix . str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
    }
      public function getResolutionTimeAttribute()
    {
        if ($this->resolved_at) {
            return $this->created_at->diffInHours($this->resolved_at);
        }
        return null;
    }

    // Closure Time (hours)
    public function getClosureTimeAttribute()
    {
        if ($this->closed_at) {
            return $this->created_at->diffInHours($this->closed_at);
        }
        return null;
    }
}
