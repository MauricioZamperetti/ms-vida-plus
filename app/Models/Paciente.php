<?php

namespace App\Models;

use App\Enums\Genero;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Paciente extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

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
