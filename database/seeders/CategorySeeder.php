<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Máquinas', 'slug' => 'maquinas', 'description' => 'Máquinas e equipamentos para construção e ferragens', 'active' => true],
            ['name' => 'Pinturas', 'slug' => 'pinturas', 'description' => 'Tintas, pincéis e materiais para pintura', 'active' => true],
            ['name' => 'Ferramentas', 'slug' => 'ferramentas', 'description' => 'Ferramentas manuais e elétricas', 'active' => true],
            ['name' => 'EPIs', 'slug' => 'epis', 'description' => 'Equipamentos de Proteção Individual', 'active' => true],
            ['name' => 'Armados', 'slug' => 'armados', 'description' => 'Materiais para construção e armação', 'active' => true],
            ['name' => 'Parafusos e Fixadores', 'slug' => 'parafusos-fixadores', 'description' => 'Parafusos, porcas, arruelas e elementos de fixação', 'active' => true],
            ['name' => 'Hidráulica e Pneumática', 'slug' => 'hidraulica-pneumatica', 'description' => 'Peças e ferramentas para sistemas hidráulicos e pneumáticos', 'active' => true],
            ['name' => 'Elétrica', 'slug' => 'eletrica', 'description' => 'Fios, cabos, ferramentas e acessórios elétricos', 'active' => true],
            ['name' => 'Jardinagem', 'slug' => 'jardinagem', 'description' => 'Ferramentas e acessórios para jardinagem e paisagismo', 'active' => true],
            ['name' => 'Segurança e Sinalização', 'slug' => 'seguranca-sinalizacao', 'description' => 'Produtos para segurança no trabalho e sinalização', 'active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
