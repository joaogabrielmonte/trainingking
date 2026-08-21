<?php

namespace Database\Seeders;

use App\Models\Exercicio;
use Illuminate\Database\Seeder;

class ExercicioSeeder extends Seeder
{
    public function run(): void
    {
        $exercicios = [
            // Peito
            ['nome' => 'Supino reto com barra', 'grupo_muscular' => 'peito', 'equipamento' => 'barra'],
            ['nome' => 'Supino inclinado com halteres', 'grupo_muscular' => 'peito', 'equipamento' => 'halteres'],
            ['nome' => 'Crucifixo reto', 'grupo_muscular' => 'peito', 'equipamento' => 'halteres'],
            ['nome' => 'Crossover', 'grupo_muscular' => 'peito', 'equipamento' => 'cabo'],
            ['nome' => 'Flexão de braço', 'grupo_muscular' => 'peito', 'equipamento' => 'peso corporal'],

            // Costas
            ['nome' => 'Puxada frontal', 'grupo_muscular' => 'costas', 'equipamento' => 'cabo'],
            ['nome' => 'Remada curvada com barra', 'grupo_muscular' => 'costas', 'equipamento' => 'barra'],
            ['nome' => 'Remada baixa (triângulo)', 'grupo_muscular' => 'costas', 'equipamento' => 'cabo'],
            ['nome' => 'Barra fixa', 'grupo_muscular' => 'costas', 'equipamento' => 'peso corporal'],
            ['nome' => 'Pulldown unilateral', 'grupo_muscular' => 'costas', 'equipamento' => 'cabo'],

            // Pernas
            ['nome' => 'Agachamento livre', 'grupo_muscular' => 'pernas', 'equipamento' => 'barra'],
            ['nome' => 'Leg press 45°', 'grupo_muscular' => 'pernas', 'equipamento' => 'máquina'],
            ['nome' => 'Cadeira extensora', 'grupo_muscular' => 'pernas', 'equipamento' => 'máquina'],
            ['nome' => 'Mesa flexora', 'grupo_muscular' => 'pernas', 'equipamento' => 'máquina'],
            ['nome' => 'Afundo com halteres', 'grupo_muscular' => 'pernas', 'equipamento' => 'halteres'],
            ['nome' => 'Cadeira adutora', 'grupo_muscular' => 'pernas', 'equipamento' => 'máquina'],
            ['nome' => 'Panturrilha em pé', 'grupo_muscular' => 'pernas', 'equipamento' => 'máquina'],

            // Ombro
            ['nome' => 'Desenvolvimento com halteres', 'grupo_muscular' => 'ombro', 'equipamento' => 'halteres'],
            ['nome' => 'Elevação lateral', 'grupo_muscular' => 'ombro', 'equipamento' => 'halteres'],
            ['nome' => 'Elevação frontal', 'grupo_muscular' => 'ombro', 'equipamento' => 'halteres'],
            ['nome' => 'Remada alta', 'grupo_muscular' => 'ombro', 'equipamento' => 'barra'],

            // Bíceps
            ['nome' => 'Rosca direta com barra', 'grupo_muscular' => 'bíceps', 'equipamento' => 'barra'],
            ['nome' => 'Rosca alternada com halteres', 'grupo_muscular' => 'bíceps', 'equipamento' => 'halteres'],
            ['nome' => 'Rosca scott', 'grupo_muscular' => 'bíceps', 'equipamento' => 'barra W'],

            // Tríceps
            ['nome' => 'Tríceps pulley', 'grupo_muscular' => 'tríceps', 'equipamento' => 'cabo'],
            ['nome' => 'Tríceps testa', 'grupo_muscular' => 'tríceps', 'equipamento' => 'barra W'],
            ['nome' => 'Mergulho no banco', 'grupo_muscular' => 'tríceps', 'equipamento' => 'peso corporal'],

            // Abdômen
            ['nome' => 'Abdominal supra', 'grupo_muscular' => 'abdômen', 'equipamento' => 'peso corporal'],
            ['nome' => 'Prancha isométrica', 'grupo_muscular' => 'abdômen', 'equipamento' => 'peso corporal'],
            ['nome' => 'Elevação de pernas', 'grupo_muscular' => 'abdômen', 'equipamento' => 'peso corporal'],
        ];

        foreach ($exercicios as $exercicio) {
            Exercicio::create($exercicio);
        }
    }
}
