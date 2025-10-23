<?php

namespace App\Services;

use App\Models\ItensPedido;
use App\Models\Pedido;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\DB;
use Log;

class VendaService
{

    public function finalizarVenda($carrinho = [], User $usuario)
    {
        try {

            DB::transaction(function () use ($carrinho, $usuario) {
                $data_pedido = new DateTime();

                $pedido = Pedido::create([
                    'user_id' => $usuario->id,
                    'data_pedido' => $data_pedido->format("Y-m-d H:i:s"),
                    'status' => "PEN",
                ]);

                $pedido->refresh();

                foreach ($carrinho as $prod) {

                    $item = ItensPedido::create([
                        'quantidade' => 1,
                        'valor' => $prod->valor,
                        'data_item' => $data_pedido->format("Y-m-d H:i:s"),
                        'produto_id' => $prod->id,
                        'pedido_id' => $pedido->id,
                    ]);
                }
            });

            return ['status' => 'ok', 'message' => 'Venda finalizada com sucesso'];

        } catch (\Exception $e) {

            DB::rollback();
            Log::error("ERRO", ['message' => $e->getMessage()]);

            return ['status' => 'error', 'message' => 'Venda não pode ser finalizada'];
        }
    }

}
