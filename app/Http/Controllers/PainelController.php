<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Peca;
use App\Models\User;
use Illuminate\Http\Request;

class PainelController extends Controller
{
    private const LIMITE_STOCK_BAIXO = 3;

    /** Painel do cliente; os administradores seguem para o painel de administração. */
    public function index(Request $request)
    {
        $utilizador = $request->user();

        if ($utilizador->is_admin) {
            return redirect()->route('admin.painel');
        }

        $compras = Compra::where('user_id', $utilizador->id);

        return view('dashboard', [
            'ultimas' => (clone $compras)->latest()->take(5)->get(),
            'numCompras' => (clone $compras)->count(),
            'totalGasto' => (float) (clone $compras)->selectRaw('COALESCE(SUM(quantidade * preco_unitario), 0) as total')->value('total'),
        ]);
    }

    public function admin()
    {
        return view('admin.painel', [
            'numPecas' => Peca::count(),
            'numCategorias' => Categoria::count(),
            'numClientes' => User::where('is_admin', false)->count(),
            'numCompras' => Compra::count(),
            'receita' => (float) Compra::selectRaw('COALESCE(SUM(quantidade * preco_unitario), 0) as total')->value('total'),
            'stockBaixo' => Peca::where('stock', '<=', self::LIMITE_STOCK_BAIXO)->orderBy('stock')->orderBy('nome')->take(8)->get(),
            'ultimasCompras' => Compra::with('user')->latest()->take(6)->get(),
            'limite' => self::LIMITE_STOCK_BAIXO,
        ]);
    }

    public function pecas(Request $request)
    {
        $pesquisa = trim((string) $request->query('pesquisa'));
        $stockBaixo = $request->boolean('stock_baixo');

        $pecas = Peca::with('categoria', 'user')
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $termo = '%'.$pesquisa.'%';
                $query->where(fn ($q) => $q->where('nome', 'like', $termo)
                    ->orWhere('referencia', 'like', $termo)
                    ->orWhere('marca', 'like', $termo));
            })
            ->when($stockBaixo, fn ($query) => $query->where('stock', '<=', self::LIMITE_STOCK_BAIXO))
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pecas', [
            'pecas' => $pecas,
            'pesquisa' => $pesquisa,
            'stockBaixo' => $stockBaixo,
            'limite' => self::LIMITE_STOCK_BAIXO,
        ]);
    }

    public function compras()
    {
        return view('admin.compras', [
            'compras' => Compra::with('user')->latest()->paginate(15),
        ]);
    }
}
