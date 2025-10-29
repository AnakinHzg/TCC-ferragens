<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ferramentasCategory = Category::where('slug', 'ferramentas')->first();
        $maquinasCategory = Category::where('slug', 'maquinas')->first();
        $pinturasCategory = Category::where('slug', 'pinturas')->first();
        $episCategory = Category::where('slug', 'epis')->first();

        $products = [
            // Ferramentas
            [
                'name' => 'Furadeira Elétrica 500W',
                'slug' => 'furadeira-eletrica-500w',
                'description' => 'Furadeira elétrica profissional com 500W de potência, ideal para trabalhos domésticos e profissionais.',
                'price' => 189.90,
                'stock' => 25,
                'sku' => 'FUR-500W-001',
                'category_id' => $ferramentasCategory->id,
                'active' => true,
            ],
            [
                'name' => 'Martelo Unha 25mm',
                'slug' => 'martelo-unha-25mm',
                'description' => 'Martelo unha profissional com cabo de madeira, ideal para carpintaria e construção.',
                'price' => 45.90,
                'stock' => 50,
                'sku' => 'MAR-25MM-001',
                'category_id' => $ferramentasCategory->id,
                'active' => true,
            ],
            [
                'name' => 'Chave de Fenda Philips',
                'slug' => 'chave-fenda-philips',
                'description' => 'Chave de fenda philips com cabo ergonômico, disponível em vários tamanhos.',
                'price' => 12.90,
                'stock' => 100,
                'sku' => 'CHV-PHI-001',
                'category_id' => $ferramentasCategory->id,
                'active' => true,
            ],
            [
                'name' => 'Alicate Universal 8"',
                'slug' => 'alicate-universal-8',
                'description' => 'Alicate universal de 8 polegadas com cabo isolado, ideal para trabalhos elétricos.',
                'price' => 35.90,
                'stock' => 30,
                'sku' => 'ALI-UNI-8-001',
                'category_id' => $ferramentasCategory->id,
                'active' => true,
            ],
            // Máquinas
            [
                'name' => 'Parafusadeira Elétrica',
                'slug' => 'parafusadeira-eletrica',
                'description' => 'Parafusadeira elétrica com bateria recarregável, torque ajustável e LED.',
                'price' => 299.90,
                'stock' => 15,
                'sku' => 'PAR-ELE-001',
                'category_id' => $maquinasCategory->id,
                'active' => true,
            ],
            [
                'name' => 'Esmerilhadeira Angular 4.1/2"',
                'slug' => 'esmerilhadeira-angular-4-5',
                'description' => 'Esmerilhadeira angular de 4.1/2" com 850W de potência, ideal para cortes e desbaste.',
                'price' => 159.90,
                'stock' => 20,
                'sku' => 'ESM-ANG-4.5-001',
                'category_id' => $maquinasCategory->id,
                'active' => true,
            ],
            // Pinturas
            [
                'name' => 'Tinta Acrílica Branca 18L',
                'slug' => 'tinta-acrilica-branca-18l',
                'description' => 'Tinta acrílica premium branca, cobertura superior, secagem rápida.',
                'price' => 89.90,
                'stock' => 40,
                'sku' => 'TIN-ACR-BR-18L',
                'category_id' => $pinturasCategory->id,
                'active' => true,
            ],
            [
                'name' => 'Pincel Trincha 3"',
                'slug' => 'pincel-trincha-3',
                'description' => 'Pincel trincha de 3 polegadas com cerdas naturais, ideal para acabamentos.',
                'price' => 18.90,
                'stock' => 60,
                'sku' => 'PIN-TRI-3-001',
                'category_id' => $pinturasCategory->id,
                'active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
