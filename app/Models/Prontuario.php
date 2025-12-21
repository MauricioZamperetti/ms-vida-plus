<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Prontuario extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;
    use HasFactory;

    protected $fillable = [
        'paciente_id',
        'consulta_id',
        'profissional_id',
        'queixa_principal',
        'historia_doenca_atual',
        'exame_fisico',
        'hipotese_diagnostica',
        'conduta',
        'observacoes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class);
    }
}
