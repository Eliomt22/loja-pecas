<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaPeca;
use App\Models\Categoria;
use App\Models\Peca;
use Illuminate\Http\Request;

/** Peças publicadas pelos próprios utilizadores (clientes). */
class VendedorController extends Controller
{
    use ValidaPeca;

    public function index(Request $request)
    {
        $this->soClientes($request);

        $pecas = Peca::with('categoria')->where('user_id', $request->user()->id)->latest()->paginate(10);

        return view('vender.index', compact('pecas'));
    }

    public function create(Request $request)
    {
        $this->soClientes($request);

        return view('vender.create', ['categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function store(Request $request)
    {
        $this->soClientes($request);

        $peca = Peca::create($this->validar($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('pecas.show', $peca)->with('sucesso', 'Peça publicada com sucesso.');
    }

    public function edit(Request $request, Peca $peca)
    {
        $this->soDono($request, $peca);

        return view('vender.edit', ['peca' => $peca, 'categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function update(Request $request, Peca $peca)
    {
        $this->soDono($request, $peca);

        $peca->update($this->validar($request, $peca));

        return redirect()->route('pecas.show', $peca)->with('sucesso', 'Peça atualizada com sucesso.');
    }

    public function destroy(Request $request, Peca $peca)
    {
        $this->soDono($request, $peca);

        $peca->delete();

        return redirect()->route('vender.index')->with('sucesso', 'Peça eliminada com sucesso.');
    }

    private function soClientes(Request $request): void
    {
        abort_if($request->user()->is_admin, 403, 'Os administradores gerem as peças no painel de administração.');
    }

    private function soDono(Request $request, Peca $peca): void
    {
        $this->soClientes($request);
        abort_unless($peca->user_id === $request->user()->id, 403, 'Só pode alterar as suas próprias peças.');
    }
}
