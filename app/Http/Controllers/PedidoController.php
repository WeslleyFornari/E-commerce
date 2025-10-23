<?php

namespace App\Http\Controllers;

use App\Models\ItensPedido;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{

    public function minhasCompras(Request $request)
    {
        $user = Auth::user();

        if ($user) {

            $pedidos = Pedido::where('user_id', $user->id)
            ->orderBy('data_pedido', 'asc')
            ->get();

            return view('site.minhas_compras.historico', compact('pedidos'));

        } else {
            return redirect()->route('login');
        }
    }

    public function detalhes(Request $request, $id)
    {
        $pedido = Pedido::find($id);
        $lista = ItensPedido::where('pedido_id', $pedido->id)->get();

        //   dd($lista);

        return view('site.minhas_compras.detalhes', compact('lista'));
    }

    public function pagar(Request $request)
    {
        return view('site.pagamento');
    }
}
