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

        // O catálogo de exemplo é carregado uma única vez (a peça SUS-001 serve de marca)
        if (Peca::where('referencia', 'SUS-001')->exists()) {
            return;
        }

        $catalogo = [
            'Travões' => [
                ['TRV-001', 'Pastilhas de travão dianteiras', 'Bosch', 'Volkswagen Golf VII', 34.90],
                ['TRV-002', 'Disco de travão ventilado', 'Brembo', 'Seat Leon III', 48.50],
                ['TRV-003', 'Pastilhas de travão traseiras', 'Brembo', 'Audi A3 8V', 29.90],
                ['TRV-004', 'Líquido de travões DOT 4', 'Bosch', 'Universal DOT 4', 7.40],
            ],
            'Filtros' => [
                ['FIL-001', 'Filtro de óleo', 'Mann', 'Renault Clio IV', 8.75],
                ['FIL-002', 'Filtro de ar', 'Bosch', 'Peugeot 208', 14.20],
                ['FIL-003', 'Filtro de habitáculo', 'Mann', 'Volkswagen Polo VI', 16.90],
                ['FIL-004', 'Filtro de combustível', 'Mahle', 'Citroën C3 III', 22.30],
            ],
            'Iluminação' => [
                ['ILU-001', 'Lâmpada H7', 'Philips', 'Universal H7', 9.99],
                ['ILU-002', 'Farol dianteiro esquerdo', 'Valeo', 'Opel Corsa E', 119.00],
                ['ILU-003', 'Kit de lâmpadas H4', 'Osram', 'Universal H4', 15.50],
                ['ILU-004', 'Farolim traseiro direito', 'Hella', 'Fiat 500', 74.90],
            ],
            'Suspensão' => [
                ['SUS-001', 'Amortecedor dianteiro', 'Monroe', 'Ford Fiesta VII', 62.00],
                ['SUS-002', 'Amortecedor traseiro', 'Sachs', 'Volkswagen Golf VII', 54.50],
                ['SUS-003', 'Mola de suspensão', 'Sachs', 'Renault Clio IV', 38.20],
                ['SUS-004', 'Braço de suspensão', 'TRW', 'Seat Ibiza IV', 57.80],
            ],
            'Motor' => [
                ['MOT-001', 'Kit de distribuição', 'Gates', 'Peugeot 208', 109.90],
                ['MOT-002', 'Bomba de água', 'Valeo', 'Opel Astra K', 46.70],
                ['MOT-003', 'Vela de ignição', 'NGK', 'Toyota Yaris III', 11.30],
                ['MOT-004', 'Correia auxiliar', 'Gates', 'Ford Focus III', 18.60],
            ],
            'Elétrica' => [
                ['ELE-001', 'Bateria 12V 70Ah', 'Varta', 'Universal 12V', 98.00],
                ['ELE-002', 'Bateria 12V 60Ah', 'Bosch', 'Universal 12V', 84.50],
                ['ELE-003', 'Alternador', 'Valeo', 'Renault Mégane III', 189.00],
                ['ELE-004', 'Motor de arranque', 'Bosch', 'Volkswagen Passat B8', 164.90],
            ],
        ];

        foreach ($catalogo as $nomeCategoria => $pecas) {
            $categoria = Categoria::firstOrCreate(
                ['nome' => $nomeCategoria],
                ['descricao' => "Peças da categoria $nomeCategoria."]
            );

            foreach ($pecas as [$referencia, $nome, $marca, $compatibilidade, $preco]) {
                Peca::firstOrCreate(['referencia' => $referencia], [
                    'categoria_id' => $categoria->id,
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
