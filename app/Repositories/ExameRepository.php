<?php

namespace App\Repositories;

use App\Models\Exame;
use Illuminate\Database\Eloquent\Collection;

class ExameRepository
{
    public function __construct(protected Exame $model) {}

    public function all(array $filters = []): Collection
    {
        $query = $this->model->with(['paciente', 'empresa', 'exameTipo']);

        if (!empty($filters['paciente_id'])) {
            $query->where('paciente_id', $filters['paciente_id']);
        }

        if (!empty($filters['empresa_id'])) {
            $query->where('empresa_id', $filters['empresa_id']);
        }

        if (!empty($filters['exame_tipo_id'])) {
            $query->where('exame_tipo_id', $filters['exame_tipo_id']);
        }

        if (!empty($filters['data_inicio'])) {
            $query->where('data_hora', '>=', $filters['data_inicio']);
        }

        if (!empty($filters['data_fim'])) {
            $query->where('data_hora', '<=', $filters['data_fim']);
        }

        return $query->orderBy('data_hora', 'asc')->get();
    }

    public function find(int $id): ?Exame
    {
        return $this->model->with(['paciente', 'empresa', 'exameTipo'])->find($id);
    }

    public function create(array $data): Exame
    {
        $exame = $this->model->create($data);
        return $exame->load(['paciente', 'empresa', 'exameTipo']);
    }

    public function update(int $id, array $data): ?Exame
    {
        $exame = $this->model->find($id);

        if (!$exame) {
            return null;
        }

        $exame->update($data);

        return $exame->load(['paciente', 'empresa', 'exameTipo']);
    }

    public function delete(int $id): bool
    {
        $exame = $this->model->find($id);

        if (!$exame) {
            return false;
        }

        return $exame->delete();
    }

    public function hasConflitoPaciente(int $pacienteId, string $dataHora, ?int $excludeId = null): bool
    {
        $query = $this->model
            ->where('paciente_id', $pacienteId)
            ->where('data_hora', $dataHora)
            ->where('status', '!=', 3); // Ignorar cancelados

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
