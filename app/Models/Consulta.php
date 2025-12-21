<?php

namespace App\Models;

use App\Enums\StatusAgendamento;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Consulta extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'empresa_id',
        'data_hora',
        'valor',
        'telemedicina',
        'link',
        'status'
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'valor' => 'decimal:2',
        'telemedicina' => 'boolean',
        'status' => StatusAgendamento::class
    ];

    protected $appends = ['status_formatado'];

    /**
     * Acessor para retornar status formatado
     */
    public function getStatusFormatadoAttribute()
    {
        if (!$this->status) {
            return null;
        }

        return [
            'id' => $this->status->value,
            'label' => $this->status->label()
        ];
    }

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

    /**
     * Relacionamento com Receitas
     */
    public function receitas()
    {
        return $this->hasMany(Receita::class);
    }
}
