<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExameTipo extends Model
{
    use HasFactory;

    protected $table = 'exame_tipos';

    protected $fillable = [
        'nome',
        'valor',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
    ];

    public function exames(): HasMany
    {
        return $this->hasMany(Exame::class);
    }
}
