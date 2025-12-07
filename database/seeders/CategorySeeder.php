<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Theoretical Categories
        $theoCategories = [
            'Legislação de Trânsito',
            'Direção Defensiva',
            'Primeiros Socorros',
            'Meio Ambiente e Cidadania',
            'Mecânica Básica'
        ];

        foreach ($theoCategories as $cat) {
            Category::create(['name' => $cat, 'type' => 'theoretical']);
        }

        // Practical Video Categories
        $pracCategories = [
            'Baliza',
            'Percurso de Rua',
            'Controle de Embreagem',
            'Manobras Especiais'
        ];

        foreach ($pracCategories as $cat) {
            Category::create(['name' => $cat, 'type' => 'practical_video']);
        }
    }
}
