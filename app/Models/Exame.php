<?php

namespace App\Models;

use App\Enums\StatusAgendamento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Exame extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'paciente_id',
        'empresa_id',
        'exame_tipo_id',
        'data_hora',
        'status',
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'status' => StatusAgendamento::class,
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

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function exameTipo(): BelongsTo
    {
        return $this->belongsTo(ExameTipo::class);
    }
}
