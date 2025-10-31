<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Charity extends Model
{
    use HasFactory;

    protected $primaryKey = 'charity_id';

    protected $fillable = [
        'type', 'description', 'date_distributed', 'amount',
        'quantity', 'receiver_id', 'created_by'
    ];
    
  
    public function receiver()
    {
        return $this->belongsTo(Receiver::class, 'receiver_id', 'receiver_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'id');
    }

    
}
