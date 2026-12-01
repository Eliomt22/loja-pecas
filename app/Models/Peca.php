<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peca extends Model
{
    protected $fillable = [
        'categoria_id', 'nome', 'referencia', 'marca', 'compatibilidade',
        'descricao', 'preco', 'stock', 'imagem_url',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}