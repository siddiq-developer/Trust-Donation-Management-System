<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $primaryKey = 'donor_id';
    
    protected $fillable = ['full_name','phone','email','address','cnic'];

    public function donations() {
        return $this->hasMany(Donation::class, 'donor_id');
    }
}

