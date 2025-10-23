<?php

namespace App\Http\Controllers;

use App\Models\Carrinho;
use App\Models\Produto;
use App\Services\VendaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::all();
        $user = Auth::user();
        $sessionId = Session::getId();

        if ($user) {
            $cart = Carrinho::where('user_id', $user->id)->with('produto')->count();
        } else {
            $cart = Carrinho::where('session_id', $sessionId)->with('produto')->count();
        }

        return view('site.home', compact('produtos', 'cart'));
    }

    public function adicionarCarrinho(Request $request, $id)
    {
        $produto = Produto::find($id);
        $user = Auth::user();
        $sessionId = Session::getId();

        Carrinho::create([
            'produto_id' => $produto->id,
            'valor' => $produto->valor,
            'user_id' => $user ? $user->id : null,
            'session_id' => $sessionId,
        ]);
    
        return redirect()->route('home')->with('success', 'Produto adicionado ao carrinho!');

    }

    public function verCarrinho(Request $request)
    {
        $user = Auth::user();
        $sessionId = Session::getId();

        if ($user) {
            $carrinho = Carrinho::where('user_id', $user->id)->with('produto')->get();
        } else {
            $carrinho = Carrinho::where('session_id', $sessionId)->with('produto')->get();
        }

        return view('site.carrinho', compact('carrinho'));
    }

    
    public function excluirCarrinho(Request $request, $id)
    {
        Carrinho::findOrFail($id)->delete();
        return redirect()->route('produtos.ver_carrinho')->with('success', 'Produto removido do carrinho.');
    }


    public function finalizarCarrinho(Request $request)
    {
        $data = $request->all(); dd($data);
        $usuario = Auth::user();
      //  $sessionId = Session::getId();
    
        $carrinho = Carrinho::where('session_id', $sessionId)->get();
       

        $venda = new VendaService();
        $resultado = $venda->finalizarVenda($carrinho, $usuario);

        if ($resultado['status'] == 'ok') {

            if ($usuario) {
                Carrinho::where('user_id', $usuario->id)->delete();
            } else {
                Carrinho::where('session_id', $sessionId)->delete();
            }

            return redirect()->route('produtos.ver_carrinho')->with('success', 'Venda realizada com sucesso!');
        } else {

            return redirect()->route('produtos.ver_carrinho')->with('error', 'Ocorreu um erro inesperado!');
        }
    }

}
