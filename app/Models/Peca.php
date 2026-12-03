<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peca extends Model
{
    protected $fillable = [
        'categoria_id', 'user_id', 'nome', 'referencia', 'marca', 'compatibilidade',
        'descricao', 'preco', 'stock', 'imagem_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}