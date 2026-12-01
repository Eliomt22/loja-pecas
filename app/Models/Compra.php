<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $fillable = ['user_id', 'peca_id', 'nome_peca', 'preco_unitario', 'quantidade'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peca()
    {
        return $this->belongsTo(Peca::class);
    }
}
