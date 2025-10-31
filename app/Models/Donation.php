<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;
   // Primary key ka naam specify karo
    protected $primaryKey = 'donation_id';
    
    protected $fillable = [
        'type', 'description', 'date_received', 'amount', 'quantity',
        'donor_id', 'created_by'
    ];

     public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id', 'donor_id');
    }
}
