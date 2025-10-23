<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends RModel
{
    protected $fillable = [

        'user_id',
        'data_pedido',
        'status'
    ];

    // protected $dates = ['data_pedido'];
    
    protected $casts = [
        'data_pedido' => 'datetime',
    ];
   
}
