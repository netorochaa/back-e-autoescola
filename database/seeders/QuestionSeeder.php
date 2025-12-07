<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Question;
use App\Models\Answer;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $legislacao = Category::where('name', 'Legislação de Trânsito')->first();
        
        if ($legislacao) {
            $q1 = Question::create([
                'category_id' => $legislacao->id,
                'text' => 'A Carteira Nacional de Habilitação (CNH) tem validade de quantos anos para condutores com menos de 50 anos?',
                'explanation' => 'Para condutores com menos de 50 anos, a validade da CNH é de 10 anos.'
            ]);
            
            Answer::create(['question_id' => $q1->id, 'text' => '5 anos', 'is_correct' => false]);
            Answer::create(['question_id' => $q1->id, 'text' => '10 anos', 'is_correct' => true]);
            Answer::create(['question_id' => $q1->id, 'text' => '3 anos', 'is_correct' => false]);
            Answer::create(['question_id' => $q1->id, 'text' => 'Indeterminada', 'is_correct' => false]);

            $q2 = Question::create([
                'category_id' => $legislacao->id,
                'text' => 'Qual a velocidade máxima permitida em vias urbanas de trânsito rápido, quando não sinalizada?',
                'explanation' => 'Em vias de trânsito rápido, a velocidade máxima é de 80 km/h.'
            ]);

            Answer::create(['question_id' => $q2->id, 'text' => '60 km/h', 'is_correct' => false]);
            Answer::create(['question_id' => $q2->id, 'text' => '80 km/h', 'is_correct' => true]);
            Answer::create(['question_id' => $q2->id, 'text' => '110 km/h', 'is_correct' => false]);
            Answer::create(['question_id' => $q2->id, 'text' => '40 km/h', 'is_correct' => false]);
        }

        $defensiva = Category::where('name', 'Direção Defensiva')->first();

        if ($defensiva) {
            $q3 = Question::create([
                'category_id' => $defensiva->id,
                'text' => 'O que é direção defensiva?',
                'explanation' => 'Direção defensiva é o conjunto de medidas e procedimentos utilizados para prevenir ou minimizar as consequências dos acidentes de trânsito.'
            ]);

            Answer::create(['question_id' => $q3->id, 'text' => 'Dirigir com medo', 'is_correct' => false]);
            Answer::create(['question_id' => $q3->id, 'text' => 'Dirigir de modo a evitar acidentes, apesar das ações incorretas dos outros', 'is_correct' => true]);
            Answer::create(['question_id' => $q3->id, 'text' => 'Dirigir sempre abaixo da velocidade mínima', 'is_correct' => false]);
            Answer::create(['question_id' => $q3->id, 'text' => 'Dirigir apenas em dias de sol', 'is_correct' => false]);
        }
    }
}
