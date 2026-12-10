<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketStatusHistories extends Model
{
    protected $fillable = [
        'ticket_id','old_status','new_status','changed_by'
    ];
}
