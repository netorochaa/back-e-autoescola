<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Student
        User::create([
            'name' => 'Aluno Teste',
            'email' => 'aluno@teste.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'address_data' => ['city' => 'São Paulo', 'state' => 'SP'],
            'experience_level' => 'Iniciante'
        ]);

        // Instructor
        $instrUser = User::create([
            'name' => 'Instrutor Carlos',
            'email' => 'instrutor@teste.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
        ]);

        Instructor::create([
            'user_id' => $instrUser->id,
            'document_photo_path' => 'path/to/doc.jpg',
            'selfie_photo_path' => 'path/to/selfie.jpg',
            'is_verified' => true,
            'bio' => 'Instrutor com 10 anos de experiência. Especialista em direção defensiva.',
            'whatsapp' => '11999999999',
            'cities' => ['São Paulo', 'Osasco'],
            'plans' => ['Aula Avulsa - R$ 80', 'Pacote 10 Aulas - R$ 750'],
            'rating_avg' => 4.8
        ]);
        
        // Another Instructor
        $instrUser2 = User::create([
            'name' => 'Instrutora Ana',
            'email' => 'ana@teste.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
        ]);

        Instructor::create([
            'user_id' => $instrUser2->id,
            'document_photo_path' => 'path/to/doc2.jpg',
            'selfie_photo_path' => 'path/to/selfie2.jpg',
            'is_verified' => true,
            'bio' => 'Paciência e dedicação. Aulas para habilitados.',
            'whatsapp' => '11988888888',
            'cities' => ['São Paulo'],
            'plans' => ['Aula Avulsa - R$ 90'],
            'rating_avg' => 5.0
        ]);
    }
}
