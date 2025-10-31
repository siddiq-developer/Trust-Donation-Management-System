<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    use HasFactory;

    protected $fillable = [
        'token_number',
        'event_type',
        'event_name',
        'donation_type',
        'description',
        'event_date',
        'receiver_name',
        'assigned_to_receiver_id',
        'status',
        'printed',
        'created_by',
    ];
}
