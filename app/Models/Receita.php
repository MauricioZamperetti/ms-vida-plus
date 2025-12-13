<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receita extends Model
{
    protected $fillable = [
        'consulta_id',
        'texto',
    ];

    /**
     * Relacionamento com Consulta
     */
    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }
}
