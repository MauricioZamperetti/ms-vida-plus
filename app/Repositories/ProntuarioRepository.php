<?php

namespace App\Repositories;

use App\Models\Prontuario;
use Illuminate\Database\Eloquent\Collection;

class ProntuarioRepository
{
    public function __construct(protected Prontuario $model) {}

    public function all(array $filters = []): Collection
    {
        $query = $this->model->with(['paciente', 'consulta', 'profissional']);

        if (!empty($filters['paciente_id'])) {
            $query->where('paciente_id', $filters['paciente_id']);
        }

        if (!empty($filters['profissional_id'])) {
            $query->where('profissional_id', $filters['profissional_id']);
        }

        if (!empty($filters['consulta_id'])) {
            $query->where('consulta_id', $filters['consulta_id']);
        }

        if (!empty($filters['data_inicio'])) {
            $query->where('created_at', '>=', $filters['data_inicio']);
        }

        if (!empty($filters['data_fim'])) {
            $query->where('created_at', '<=', $filters['data_fim']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function find(int $id): ?Prontuario
    {
        return $this->model->with(['paciente', 'consulta', 'profissional'])->find($id);
    }

    public function create(array $data): Prontuario
    {
        $prontuario = $this->model->create($data);
        return $prontuario->load(['paciente', 'consulta', 'profissional']);
    }

    public function update(int $id, array $data): ?Prontuario
    {
        $prontuario = $this->model->find($id);

        if (!$prontuario) {
            return null;
        }

        $prontuario->update($data);

        return $prontuario->load(['paciente', 'consulta', 'profissional']);
    }

    public function delete(int $id): bool
    {
        $prontuario = $this->model->find($id);

        if (!$prontuario) {
            return false;
        }

        return $prontuario->delete();
    }

    public function getByPaciente(int $pacienteId): Collection
    {
        return $this->model
            ->with(['consulta', 'profissional'])
            ->where('paciente_id', $pacienteId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByProfissional(int $profissionalId): Collection
    {
        return $this->model
            ->with(['paciente', 'consulta'])
            ->where('profissional_id', $profissionalId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
