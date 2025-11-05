<?php

namespace Database\Seeders;

use App\Models\Pregunta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PreguntasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $preguntas = [
            '¿Cuál es el nombre de tu primera mascota?',
            '¿En qué ciudad naciste?',
            '¿Cuál es el nombre de tu mejor amigo de la infancia?',
            '¿Cuál es tu comida favorita?',
            '¿Cuál es el nombre de tu madre?',
            '¿Cuál es el nombre de tu padre?',
            '¿Cuál fue el nombre de tu primera escuela?',
            '¿Cuál es tu color favorito?',
            '¿Cuál es el nombre de tu película favorita?',
            '¿Cuál es tu libro favorito?',
        ];

        foreach ($preguntas as $pregunta) {
            Pregunta::create([
                'pregunta' => $pregunta
            ]);
        }
    }
}
