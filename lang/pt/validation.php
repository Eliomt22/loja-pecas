<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser texto.',
    'email' => 'Introduza um email válido.',
    'lowercase' => 'O campo :attribute deve estar em minúsculas.',
    'unique' => 'Esse valor de :attribute já está registado.',
    'confirmed' => 'A confirmação de :attribute não coincide.',
    'current_password' => 'A palavra-passe está incorreta.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'numeric' => 'O campo :attribute deve ser um número.',
    'exists' => 'O valor escolhido em :attribute não existe.',
    'image' => 'O ficheiro tem de ser uma imagem.',
    'mimes' => 'O campo :attribute deve ser do tipo :values.',
    'uploaded' => 'Não foi possível carregar o campo :attribute.',
    'min' => [
        'numeric' => 'O campo :attribute deve ser pelo menos :min.',
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'max' => [
        'numeric' => 'O campo :attribute não pode ser superior a :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
        'file' => 'O ficheiro não pode ultrapassar :max KB.',
    ],
    'password' => [
        'letters' => 'A :attribute deve ter pelo menos uma letra.',
        'mixed' => 'A :attribute deve ter maiúsculas e minúsculas.',
        'numbers' => 'A :attribute deve ter pelo menos um número.',
        'symbols' => 'A :attribute deve ter pelo menos um símbolo.',
        'uncompromised' => 'Escolha outra :attribute.',
    ],
    'attributes' => [
        'name' => 'nome',
        'password' => 'palavra-passe',
        'current_password' => 'palavra-passe atual',
        'categoria_id' => 'categoria',
        'referencia' => 'referência',
        'descricao' => 'descrição',
        'preco' => 'preço',
    ],
];
