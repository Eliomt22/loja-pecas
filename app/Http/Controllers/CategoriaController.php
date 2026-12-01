<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('pecas')->orderBy('nome')->paginate(9);

        return view('categorias.index', compact('categorias'));
    }

    public function show(Categoria $categoria)
    {
        $pecas = $categoria->pecas()->orderBy('nome')->paginate(9);

        return view('categorias.show', compact('categoria', 'pecas'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $categoria = Categoria::create($this->validar($request));

        return redirect()->route('categorias.show', $categoria)
            ->with('sucesso', 'Categoria criada com sucesso.');
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $categoria->update($this->validar($request, $categoria));

        return redirect()->route('categorias.show', $categoria)
            ->with('sucesso', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->pecas()->exists()) {
            return back()->with('erro', 'Não é possível eliminar uma categoria com peças.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('sucesso', 'Categoria eliminada com sucesso.');
    }

    private function validar(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:100', Rule::unique('categorias')->ignore($categoria?->id)],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
            'nome.unique' => 'Já existe uma categoria com esse nome.',
            'descricao.max' => 'A descrição não pode ter mais de 1000 caracteres.',
        ]);
    }
}