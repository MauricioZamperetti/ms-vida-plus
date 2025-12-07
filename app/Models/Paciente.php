<?php

namespace App\Models;

use App\Enums\Genero;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'email',
        'cpf',
        'telefone',
        'data_nascimento',
        'genero',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'genero' => Genero::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
