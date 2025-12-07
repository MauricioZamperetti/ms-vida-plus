<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Especializacao extends Model
{
    use HasFactory;

    protected $table = 'especializacoes';

    protected $fillable = [
        'nome',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relação N:N com Profissionais
     */
    public function profissionais(): BelongsToMany
    {
        return $this->belongsToMany(
            Profissional::class,
            'profissional_especializacao',
            'especializacao_id',
            'profissional_id'
        )->withTimestamps();
    }
}
