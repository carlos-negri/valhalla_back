<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Appointment extends Model
{
    protected $table = 'appointments';
    protected $fillable = [
        'customerId',
        'data_hora_inicio',
        'data_hora_fim',
    ];


    protected function casts(): array
    {
        return [
            'data_hora_inicio' => 'datetime:d-m-Y H:i:s',
            'data_hora_fim' => 'datetime:d-m-Y H:i:s',
        ];
    }

        public function customer()
    {
        return $this->belongsTo(Customer::class, 'customerId');
    }
}
