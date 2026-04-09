<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Http\Requests\StoreProdutoRequest;

class ProdutoController extends Controller
{
    public function index()
    {
        return Produto::all();
    }

    public function store(StoreProdutoRequest $request)
    {
        return Produto::create($request->validated());
    }

    public function show($id)
    {
        return Produto::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($request->all());
        return $produto;
    }

    public function destroy($id)
    {
        Produto::destroy($id);
        return response()->json(['ok' => true]);
    }
}