<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendas;
use Illuminate\Support\Facades\Log;

class VendasController extends Controller
{
    public function getValorTotal(){
        $allVendas = Vendas::select('valor_produto')->get();
        $valorTotal = 0;


        foreach ($allVendas as $venda){
            $valorTotal += $venda->valor_produto;
        }

        return response()->json(['total' => $valorTotal]);
    }

    public function getPedidos(){
        $allpedidos = Vendas::select('*')->count();

        return response()->json(['total' => $allpedidos]);
    }
    public function valorMedio(){
        $valorMedio = Vendas::avg('valor_produto');
    
        return response()->json(['media' => $valorMedio]);
    
        }

    public function ultimasVendas(){
        $ultimasVendas = Vendas::select('*')
        ->take(5)
        ->orderBy('created_at','desc')
        ->get();

        return response()->json(['vendas' => $ultimasVendas]);
    }

    public function allVendas(){
        $allVendas = Vendas::all();
    
        return response()->json(['vendas' =>$allVendas]);
        }

        public function updateVenda(Request $request){
            $updatedVenda = $request->validate([
                'nome_produto' => 'required',
                'valor' => 'required',
                'tipo_pagamento' => 'required',
                'id' => 'required'
            ]);
            Log::debug($updatedVenda);

            try{
            $venda = Vendas::where('id', $updatedVenda['id'])->first();
            Log::debug($venda);
            Log::debug("venda de cima");
            $venda->nome_produto = $updatedVenda['nome_produto'];
            $venda->valor_produto = $updatedVenda['valor'];
            $venda->tipo_pagamento = $updatedVenda['tipo_pagamento'];
            Log::debug("Venda de baixo");
            Log::debug($venda);
            $venda->save();
            

            return response()->json(['message' => 'Venda atualizada com sucesso']);
            }catch(\Throwable $e){
                return response()->json(['message' => $e]);
            }
            


        }
}
