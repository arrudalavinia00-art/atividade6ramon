<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function show()
    {
        return view('produto');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => ['required', 'max:255'],
            'descricao' => ['required'],
            'preco_inicial' => ['required', 'numeric'],
            'data_limite' => ['required', 'date'],
        ]);

        Produto::create($request->all());

        return redirect()->back()->with('success', 'Produto cadastrado com sucesso!');
    }
}
