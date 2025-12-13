<?php

namespace App\Traits;

use App\Enums\StatusAgendamento;
use Illuminate\Database\Eloquent\Model;

trait FormatStatusTrait
{
    /**
     * Formatar status de um modelo
     */
    public function formatarStatus(Model $model): array
    {
        if ($model->status instanceof StatusAgendamento) {
            return [
                'id' => $model->status->value,
                'label' => $model->status->label()
            ];
        }

        return [
            'id' => $model->status,
            'label' => StatusAgendamento::from($model->status)->label()
        ];
    }

    /**
     * Formatar status de uma coleção
     */
    public function formatarStatusColecao($collection)
    {
        return $collection->map(function ($item) {
            return $this->adicionarStatusFormatado($item);
        });
    }

    /**
     * Adicionar status formatado ao modelo
     */
    public function adicionarStatusFormatado(Model $model)
    {
        $statusFormatado = $this->formatarStatus($model);
        
        // Preservar o status original e adicionar o formatado
        $model->setAttribute('status_formatado', $statusFormatado);
        
        return $model;
    }
}
