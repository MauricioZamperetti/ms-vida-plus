<?php

namespace Database\Seeders;

use App\Models\ExameTipo;
use Illuminate\Database\Seeder;

class ExameTipoSeeder extends Seeder
{
    public function run(): void
    {
        $exameTipos = [
            [
                'nome' => 'Hemograma Completo',
                'valor' => 45.00,
            ],
            [
                'nome' => 'Ressonância Magnética Cerebral',
                'valor' => 850.00,
            ],
            [
                'nome' => 'Ultrassonografia Abdominal',
                'valor' => 180.00,
            ],
            [
                'nome' => 'Eletrocardiograma (ECG)',
                'valor' => 75.00,
            ],
            [
                'nome' => 'Tomografia Computadorizada Torácica',
                'valor' => 420.00,
            ],
        ];

        foreach ($exameTipos as $exameTipo) {
            ExameTipo::firstOrCreate(
                ['nome' => $exameTipo['nome']],
                ['valor' => $exameTipo['valor']]
            );
        }
    }
}
