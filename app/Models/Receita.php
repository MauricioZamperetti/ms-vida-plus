<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Receita extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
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
