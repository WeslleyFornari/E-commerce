<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {

        $categorias = Categoria::all();
        $produtos = Produto::all();

        return view('site.categorias.index', compact('categorias','produtos'));
    }

    public function tipo(Request $request, $id)
    {
        $cat_atual = Categoria::find($id);
        $categorias = Categoria::all();
        $produtos = Produto::where('categoria_id', $id)->get();

        return view('site.categorias.tipo', compact('categorias','produtos', 'id', 'cat_atual'));
    }
}
