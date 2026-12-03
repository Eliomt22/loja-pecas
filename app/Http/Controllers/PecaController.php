<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Peca;
use App\Http\Controllers\Concerns\ValidaPeca;
use Illuminate\Http\Request;

class PecaController extends Controller
{
    use ValidaPeca;

    public function index(Request $request)
    {
        $ordenar = $request->query('ordenar') === 'preco' ? 'preco' : 'nome';
        $direcao = $request->query('direcao') === 'desc' ? 'desc' : 'asc';

        // Filtros de pesquisa: todos são opcionais e podem ser combinados
        $filtros = [
            'pesquisa' => trim((string) $request->query('pesquisa')),
            'categoria' => $request->integer('categoria') ?: null,
            'marca' => (string) $request->query('marca'),
            'preco_min' => is_numeric($request->query('preco_min')) ? $request->query('preco_min') : null,
            'preco_max' => is_numeric($request->query('preco_max')) ? $request->query('preco_max') : null,
            'em_stock' => $request->boolean('em_stock') ? 1 : null,
        ];

        $pecas = Peca::with('categoria')
            ->when($filtros['pesquisa'] !== '', function ($query) use ($filtros) {
                $termo = '%'.$filtros['pesquisa'].'%';
                $query->where(function ($q) use ($termo) {
                    $q->where('nome', 'like', $termo)
                        ->orWhere('referencia', 'like', $termo)
                        ->orWhere('compatibilidade', 'like', $termo);
                });
            })
            ->when($filtros['categoria'], fn ($query, $categoria) => $query->where('categoria_id', $categoria))
            ->when($filtros['marca'] !== '', fn ($query) => $query->where('marca', $filtros['marca']))
            ->when($filtros['preco_min'] !== null, fn ($query) => $query->where('preco', '>=', $filtros['preco_min']))
            ->when($filtros['preco_max'] !== null, fn ($query) => $query->where('preco', '<=', $filtros['preco_max']))
            ->when($filtros['em_stock'], fn ($query) => $query->where('stock', '>', 0))
            ->orderBy($ordenar, $direcao)
            ->paginate(9)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        $marcas = Peca::select('marca')->distinct()->orderBy('marca')->pluck('marca');

        return view('pecas.index', compact('pecas', 'categorias', 'marcas', 'filtros', 'ordenar', 'direcao'));
    }

    public function show(Peca $peca)
    {
        $peca->load('categoria', 'user');

        // Outras peças da mesma categoria (relação 1 para muitos)
        $relacionadas = Peca::where('categoria_id', $peca->categoria_id)
            ->whereKeyNot($peca->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('pecas.show', compact('peca', 'relacionadas'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('pecas.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $peca = Peca::create($this->validar($request));

        return redirect()->route('pecas.show', $peca)
            ->with('sucesso', 'Peça criada com sucesso.');
    }

    public function edit(Peca $peca)
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('pecas.edit', compact('peca', 'categorias'));
    }

    public function update(Request $request, Peca $peca)
    {
        $peca->update($this->validar($request, $peca));

        return redirect()->route('pecas.show', $peca)
            ->with('sucesso', 'Peça atualizada com sucesso.');
    }

    public function destroy(Peca $peca)
    {
        $peca->delete();

        return redirect()->route('pecas.index')
            ->with('sucesso', 'Peça eliminada com sucesso.');
    }
}
