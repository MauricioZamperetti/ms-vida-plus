<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'empresa_id',
        'data_hora',
        'valor',
        'telemedicina',
        'link'
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'valor' => 'decimal:2',
        'telemedicina' => 'boolean'
    ];

    /**
     * Relacionamento com Paciente
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    /**
     * Relacionamento com Profissional
     */
    public function profissional()
    {
        return $this->belongsTo(Profissional::class);
    }

    /**
     * Relacionamento com Empresa
     */
    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }
}
