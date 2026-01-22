<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Appointment;

class Customer extends Model
{
    protected $table = 'customers';
    protected $fillable = [
        'customerName',
        'customerPhone',
    ];

    public function user()
        {
            return $this->belongsTo(\App\Models\User::class, 'user_id');
        }
    public function appointments()
        {
            return $this->hasMany(Appointment::class);
        }
}
