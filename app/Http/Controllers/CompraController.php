<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Peca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index(Request $request)
    {
        $this->bloquearAdmin($request);

        $compras = Compra::where('user_id', $request->user()->id)->latest()->paginate(10);

        return view('compras.index', compact('compras'));
    }

    public function store(Request $request, Peca $peca)
    {
        $this->bloquearAdmin($request);

        $dados = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1'],
        ], [
            'quantidade.required' => 'Indique a quantidade.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima é 1.',
        ]);

        if ($peca->user_id === $request->user()->id) {
            return back()->with('erro', 'Não pode comprar as suas próprias peças.');
        }

        // A transação impede que se venda mais do que existe em stock
        $comprou = DB::transaction(function () use ($request, $peca, $dados) {
            $atual = Peca::lockForUpdate()->findOrFail($peca->id);

            if ($atual->stock < $dados['quantidade']) {
                return false;
            }

            $atual->decrement('stock', $dados['quantidade']);

            Compra::create([
                'user_id' => $request->user()->id,
                'peca_id' => $atual->id,
                'nome_peca' => $atual->nome,
                'preco_unitario' => $atual->preco,
                'quantidade' => $dados['quantidade'],
            ]);

            return true;
        });

        if (! $comprou) {
            return back()->with('erro', 'Não há stock suficiente.');
        }

        return redirect()->route('compras.index')->with('sucesso', 'Compra registada com sucesso.');
    }

    private function bloquearAdmin(Request $request): void
    {
        abort_if($request->user()->is_admin, 403, 'Os administradores não podem comprar.');
    }
}
