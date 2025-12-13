<?php

namespace Database\Seeders;

use App\Models\Especializacao;
use Illuminate\Database\Seeder;

class EspecializacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $especializacoes = [
            ['nome' => 'Cardiologia'],
            ['nome' => 'Dermatologia'],
            ['nome' => 'Oftalmologia'],
            ['nome' => 'Pediatria'],
            ['nome' => 'Orthopedia'],
            ['nome' => 'Neurologia'],
            ['nome' => 'Psiquiatria'],
            ['nome' => 'Gastroenterologia'],
            ['nome' => 'Oncologia'],
            ['nome' => 'Pneumologia'],
        ];

        foreach ($especializacoes as $especializacao) {
            Especializacao::create($especializacao);
        }

        $this->command->info('10 especializações cadastradas com sucesso!');
    }
}
