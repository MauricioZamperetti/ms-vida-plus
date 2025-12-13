<?php

namespace App\Repositories;

use App\Models\Receita;
use Illuminate\Database\Eloquent\Collection;

class ReceitaRepository
{
    public function __construct(protected Receita $model) {}

    /**
     * Obter todas as receitas com filtros opcionais
     */
    public function all(array $filters = []): Collection
    {
        $query = $this->model->with(['consulta', 'consulta.paciente']);

        if (!empty($filters['paciente_id'])) {
            $query->whereHas('consulta', function ($q) use ($filters) {
                $q->where('paciente_id', $filters['paciente_id']);
            });
        }

        if (!empty($filters['consulta_id'])) {
            $query->where('consulta_id', $filters['consulta_id']);
        }

        return $query->get();
    }

    /**
     * Obter receita por ID
     */
    public function findById(int $id): ?Receita
    {
        return $this->model->with(['consulta', 'consulta.paciente'])->find($id);
    }

    /**
     * Criar nova receita
     */
    public function create(array $data): Receita
    {
        $receita = $this->model->create($data);
        return $receita->load(['consulta', 'consulta.paciente']);
    }

    /**
     * Obter receitas por consulta
     */
    public function findByConsultaId(int $consultaId): Collection
    {
        return $this->model->with(['consulta', 'consulta.paciente'])
            ->where('consulta_id', $consultaId)
            ->get();
    }
}
