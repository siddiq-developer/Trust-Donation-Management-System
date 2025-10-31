<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Receiver extends Model
// {
//     protected $primaryKey = 'receiver_id';

//     public function charities()
//     {
//         return $this->hasMany(Charity::class, 'receiver_id', 'receiver_id');
//     }
// }


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receiver extends Model
{
    use HasFactory;
    protected $primaryKey = 'receiver_id';
    protected $fillable = ['full_name','phone','address','cnic'];

    public function charities() {
        return $this->hasMany(Charity::class, 'receiver_id');
    }
}
