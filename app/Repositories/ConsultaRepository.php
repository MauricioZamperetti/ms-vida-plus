<?php

namespace App\Repositories;

use App\Models\Consulta;

class ConsultaRepository
{
    public function __construct(private Consulta $model)
    {
    }

    /**
     * Obter todas as consultas com filtros opcionais
     *
     * @param array $filters Filtros opcionais: paciente_id, profissional_id, empresa_id, data_inicio, data_fim
     */
    public function all(array $filters = [])
    {
        $query = $this->model->with('paciente', 'profissional', 'empresa');

        if (!empty($filters['paciente_id'])) {
            $query->where('paciente_id', $filters['paciente_id']);
        }

        if (!empty($filters['profissional_id'])) {
            $query->where('profissional_id', $filters['profissional_id']);
        }

        if (!empty($filters['empresa_id'])) {
            $query->where('empresa_id', $filters['empresa_id']);
        }

        if (!empty($filters['data_inicio']) && !empty($filters['data_fim'])) {
            $query->whereBetween('data_hora', [$filters['data_inicio'], $filters['data_fim']]);
        }

        return $query->get();
    }

    /**
     * Obter consulta por ID
     */
    public function findById($id)
    {
        return $this->model->with('paciente', 'profissional', 'empresa')->find($id);
    }

    /**
     * Criar nova consulta
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Atualizar consulta
     */
    public function update($id, array $data)
    {
        $consulta = $this->findById($id);

        if (!$consulta) {
            return null;
        }

        $consulta->update($data);

        return $consulta->load('paciente', 'profissional', 'empresa');
    }

    /**
     * Deletar consulta
     */
    public function delete($id)
    {
        $consulta = $this->findById($id);

        if (!$consulta) {
            return false;
        }

        return $consulta->delete();
    }

    /**
     * Verificar se existe conflito de horário para o paciente
     * A consulta dura 1 hora a partir do horário selecionado
     * Ex: Se agendar às 14:00, a consulta vai de 14:00 a 15:00
     * Ignora consultas canceladas (status = 3)
     */
    public function hasConflictoPaciente($pacienteId, $dataHora, $excludeId = null)
    {
        $dataHoraCarbon = \Carbon\Carbon::parse($dataHora);
        
        $query = $this->model
            ->where('paciente_id', $pacienteId)
            ->where('data_hora', $dataHoraCarbon)
            ->where('status', '!=', 3); // Ignorar cancelados

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Verificar se existe conflito de horário para o profissional
     * A consulta dura 1 hora a partir do horário selecionado
     * Ex: Se agendar às 14:00, a consulta vai de 14:00 a 15:00
     * Ignora consultas canceladas (status = 3)
     */
    public function hasConflitoProfissional($profissionalId, $dataHora, $excludeId = null)
    {
        $dataHoraCarbon = \Carbon\Carbon::parse($dataHora);
        
        $query = $this->model
            ->where('profissional_id', $profissionalId)
            ->where('data_hora', $dataHoraCarbon)
            ->where('status', '!=', 3); // Ignorar cancelados

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
