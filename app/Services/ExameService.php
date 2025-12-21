<?php

namespace App\Services;

use App\Repositories\ExameRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Exame;
use Carbon\Carbon;
use InvalidArgumentException;
use Illuminate\Support\Facades\Log;

class ExameService
{
    public function __construct(protected ExameRepository $repository) {}

    public function getAllExames(array $filters = []): Collection
    {
        return $this->repository->all($filters);
    }

    public function getExameById(int $id): ?Exame
    {
        return $this->repository->find($id);
    }

    public function createExame(array $data): Exame
    {
        $this->validarHorario($data['data_hora']);
        $this->validarConflitoPaciente($data['paciente_id'], $data['data_hora']);

        $exame = $this->repository->create($data);

        Log::info('Exame criado com sucesso', [
            'exame_id' => $exame->id,
            'paciente_id' => $data['paciente_id'],
            'exame_tipo_id' => $data['exame_tipo_id'] ?? null,
            'data_hora' => $data['data_hora'],
        ]);

        return $exame;
    }

    public function updateExame(int $id, array $data): ?Exame
    {
        $exame = $this->repository->find($id);

        if (!$exame) {
            return null;
        }

        $dataHora = $data['data_hora'] ?? $exame->data_hora->format('Y-m-d H:i:s');
        $pacienteId = $data['paciente_id'] ?? $exame->paciente_id;

        $this->validarHorario($dataHora);
        $this->validarConflitoPaciente($pacienteId, $dataHora, $id);

        $statusAntigo = $exame->status;
        $exameAtualizado = $this->repository->update($id, $data);

        Log::info('Exame atualizado', [
            'exame_id' => $id,
            'status_anterior' => $statusAntigo,
            'status_novo' => $exameAtualizado->status ?? null,
            'alteracoes' => array_keys($data),
        ]);

        return $exameAtualizado;
    }

    public function deleteExame(int $id): bool
    {
        return $this->repository->delete($id);
    }

    private function validarHorario(string $dataHora): void
    {
        $carbon = Carbon::parse($dataHora);
        $minutos = $carbon->minute;

        if ($minutos !== 0 && $minutos !== 30) {
            throw new InvalidArgumentException(
                'O horário do exame deve ser em intervalos de 30 minutos (ex: 08:00, 08:30, 09:00).'
            );
        }
    }

    private function validarConflitoPaciente(int $pacienteId, string $dataHora, ?int $excludeId = null): void
    {
        if ($this->repository->hasConflitoPaciente($pacienteId, $dataHora, $excludeId)) {
            throw new InvalidArgumentException(
                'O paciente já possui um exame agendado neste horário.'
            );
        }
    }
}
