<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItensPedido extends RModel
{
   protected $fillable = [

        'produto_id',
        'pedido_id',
        'quantidade',
        'data_item',
        'valor'
   ];

    
   protected $casts = [

    'data_item' => 'datetime',
   ];

  public function produto()
  {
      return $this->hasOne(Produto::class, 'id', 'produto_id');
  }
}
