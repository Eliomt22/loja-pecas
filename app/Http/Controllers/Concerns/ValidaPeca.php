<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Peca;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

trait ValidaPeca
{
    protected function validar(Request $request, ?Peca $peca = null): array
    {
        $dados = $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'referencia' => ['required', 'string', 'max:50', Rule::unique('pecas')->ignore($peca?->id)],
            'marca' => ['required', 'string', 'max:100'],
            'compatibilidade' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string', 'min:10'],
            'preco' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'min' => 'O campo :attribute está abaixo do mínimo (:min).',
            'max' => 'O campo :attribute excede o máximo (:max).',
            'categoria_id.exists' => 'A categoria escolhida não existe.',
            'referencia.unique' => 'Já existe uma peça com essa referência.',
            'preco.numeric' => 'O preço deve ser um número.',
            'stock.integer' => 'O stock deve ser um número inteiro.',
            'imagem.image' => 'O ficheiro tem de ser uma imagem.',
            'imagem.mimes' => 'A imagem deve ser JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar 2 MB.',
            'imagem.uploaded' => 'Não foi possível carregar a imagem.',
        ]);

        unset($dados['imagem']);

        // O envio da imagem (Cloudinary ou disco local) fica no ImagemService
        if ($request->hasFile('imagem')) {
            $dados['imagem_url'] = app(ImagemService::class)->guardar($request->file('imagem'));
        }

        return $dados;
    }
}
