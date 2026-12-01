<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Peca;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Utilizadores de teste (só são criados se ainda não existirem)
        $admin = User::firstOrCreate(
            ['email' => 'admin@lojapecas.pt'],
            ['name' => 'Administrador', 'password' => 'Admin12345']
        );
        $admin->forceFill(['is_admin' => true])->save();

        User::firstOrCreate(
            ['email' => 'cliente@lojapecas.pt'],
            ['name' => 'Cliente Teste', 'password' => 'Cliente12345']
        );

        // O catálogo de exemplo só é criado numa base de dados sem peças
        if (Peca::exists()) {
            return;
        }

        $catalogo = [
            'Travões' => [
                ['TRV-001', 'Pastilhas de travão dianteiras', 'Bosch', 'Volkswagen Golf VII', 34.90],
                ['TRV-002', 'Disco de travão ventilado', 'Brembo', 'Seat Leon III', 48.50],
            ],
            'Filtros' => [
                ['FIL-001', 'Filtro de óleo', 'Mann', 'Renault Clio IV', 8.75],
                ['FIL-002', 'Filtro de ar', 'Bosch', 'Peugeot 208', 14.20],
            ],
            'Iluminação' => [
                ['ILU-001', 'Lâmpada H7', 'Philips', 'Universal H7', 9.99],
                ['ILU-002', 'Farol dianteiro esquerdo', 'Valeo', 'Opel Corsa E', 119.00],
            ],
        ];

        foreach ($catalogo as $nomeCategoria => $pecas) {
            $categoria = Categoria::firstOrCreate(
                ['nome' => $nomeCategoria],
                ['descricao' => "Peças da categoria $nomeCategoria."]
            );

            foreach ($pecas as [$referencia, $nome, $marca, $compatibilidade, $preco]) {
                Peca::create([
                    'categoria_id' => $categoria->id,
                    'referencia' => $referencia,
                    'nome' => $nome,
                    'marca' => $marca,
                    'compatibilidade' => $compatibilidade,
                    'descricao' => "$nome da marca $marca, compatível com $compatibilidade.",
                    'preco' => $preco,
                    'stock' => 10,
                ]);
            }
        }
    }
}
