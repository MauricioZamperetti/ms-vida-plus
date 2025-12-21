<?php

namespace App\Models;

use App\Enums\Genero;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use OwenIt\Auditing\Contracts\Auditable;

class Profissional extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $table = 'profissionais';

    protected $fillable = [
        'user_id',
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

    /**
     * Relação N:N com Especializações
     */
    public function especializacoes(): BelongsToMany
    {
        return $this->belongsToMany(
            Especializacao::class,
            'profissional_especializacao'
        );
    }

    /**
     * Relação N:N com Empresas
     */
    public function empresas(): BelongsToMany
    {
        return $this->belongsToMany(
            Empresa::class,
            'empresa_profissional',
            'profissional_id',
            'empresa_id'
        );
    }

    /**
     * Relação com User (conta de acesso)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
