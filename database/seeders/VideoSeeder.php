<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $baliza = Category::where('name', 'Baliza')->first();

        if ($baliza) {
            Video::create([
                'category_id' => $baliza->id,
                'title' => 'Como fazer baliza perfeita',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', // Placeholder
                'duration' => 300 // 5 mins
            ]);
            
            Video::create([
                'category_id' => $baliza->id,
                'title' => 'Erros comuns na baliza',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => 180 // 3 mins
            ]);
        }

        $percurso = Category::where('name', 'Percurso de Rua')->first();

        if ($percurso) {
            Video::create([
                'category_id' => $percurso->id,
                'title' => 'Atenção nos cruzamentos',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => 420 // 7 mins
            ]);
        }
    }
}
