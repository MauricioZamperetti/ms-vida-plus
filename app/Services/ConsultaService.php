<?php

namespace App\Services;

use App\Models\Profissional;
use App\Repositories\ConsultaRepository;
use Exception;
use Illuminate\Support\Facades\Log;

class ConsultaService
{
    public function __construct(private ConsultaRepository $repository)
    {
    }

    /**
     * Obter todas as consultas com filtros opcionais
     *
     * @param array $filters Filtros: paciente_id, profissional_id, empresa_id, data_inicio, data_fim
     */
    public function getAllConsultas(array $filters = [])
    {
        try {
            return $this->repository->all($filters);
        } catch (Exception $e) {
            throw new Exception('Erro ao buscar consultas: ' . $e->getMessage());
        }
    }

    /**
     * Obter consulta por ID
     */
    public function getConsultaById($id)
    {
        try {
            return $this->repository->findById($id);
        } catch (Exception $e) {
            throw new Exception('Erro ao buscar consulta: ' . $e->getMessage());
        }
    }

    /**
     * Criar consulta
     */
    public function createConsulta(array $data)
    {
        try {
            // Validar horário fixo (apenas horas cheias: 09:00, 10:00, etc)
            $this->validarHorarioFixo($data['data_hora']);

            // Validar se o profissional está vinculado à empresa
            $this->validarProfissionalVinculadoEmpresa($data['profissional_id'], $data['empresa_id']);

            // Validar conflito de horário do paciente
            $this->validarConflitoPaciente($data['paciente_id'], $data['data_hora']);

            // Validar conflito de horário do profissional
            $this->validarConflitoProfissional($data['profissional_id'], $data['data_hora']);

            // Gerar link do Google Meet se for telemedicina
            if (!empty($data['telemedicina']) && $data['telemedicina'] === true) {
                $data['link'] = $this->gerarLinkGoogleMeet();
            } else {
                $data['telemedicina'] = false;
                $data['link'] = null;
            }

            $consulta = $this->repository->create($data);

            Log::info('Consulta criada com sucesso', [
                'consulta_id' => $consulta->id,
                'paciente_id' => $data['paciente_id'],
                'profissional_id' => $data['profissional_id'],
                'empresa_id' => $data['empresa_id'],
                'data_hora' => $data['data_hora'],
                'telemedicina' => $data['telemedicina'],
            ]);

            return $consulta;
        } catch (Exception $e) {
            Log::error('Erro ao criar consulta', [
                'paciente_id' => $data['paciente_id'] ?? null,
                'profissional_id' => $data['profissional_id'] ?? null,
                'error' => $e->getMessage(),
            ]);
            throw new Exception($e->getMessage(), (int) $e->getCode());
        }
    }

    /**
     * Gerar link mock do Google Meet
     */
    private function gerarLinkGoogleMeet(): string
    {
        $meetCode = substr(md5(uniqid()), 0, 3) . '-' . substr(md5(rand()), 0, 4) . '-' . substr(md5(time()), 0, 3);
        return 'https://meet.google.com/' . $meetCode;
    }

    /**
     * Validar se o horário é fixo (apenas horas cheias)
     * Ex: 09:00:00, 10:00:00, 14:00:00
     */
    private function validarHorarioFixo($dataHora): void
    {
        $carbon = \Carbon\Carbon::parse($dataHora);

        if ($carbon->minute !== 0 || $carbon->second !== 0) {
            throw new Exception('O horário da consulta deve ser em horas cheias (ex: 09:00, 10:00, 14:00).', 422);
        }
    }

    /**
     * Validar se o profissional está vinculado à empresa
     */
    private function validarProfissionalVinculadoEmpresa($profissionalId, $empresaId): void
    {
        $profissional = Profissional::find($profissionalId);

        if (!$profissional) {
            throw new Exception('Profissional não encontrado.', 404);
        }

        $vinculado = $profissional->empresas()->where('empresas.id', $empresaId)->exists();

        if (!$vinculado) {
            throw new Exception('O profissional não está vinculado à empresa selecionada.', 422);
        }
    }

    /**
     * Validar conflito de horário do paciente
     */
    private function validarConflitoPaciente($pacienteId, $dataHora, $excludeId = null): void
    {
        if ($this->repository->hasConflictoPaciente($pacienteId, $dataHora, $excludeId)) {
            throw new Exception('O paciente já possui uma consulta agendada neste horário.', 422);
        }
    }

    /**
     * Validar conflito de horário do profissional
     */
    private function validarConflitoProfissional($profissionalId, $dataHora, $excludeId = null): void
    {
        if ($this->repository->hasConflitoProfissional($profissionalId, $dataHora, $excludeId)) {
            throw new Exception('O profissional já possui uma consulta agendada neste horário.', 422);
        }
    }

    /**
     * Atualizar consulta
     */
    public function updateConsulta($id, array $data)
    {
        try {
            $consulta = $this->repository->findById($id);

            if (!$consulta) {
                return null;
            }

            // Se alterou data_hora, validar horário fixo
            if (isset($data['data_hora'])) {
                $this->validarHorarioFixo($data['data_hora']);
            }

            // Se alterou profissional ou empresa, validar vínculo
            $profissionalId = $data['profissional_id'] ?? $consulta->profissional_id;
            $empresaId = $data['empresa_id'] ?? $consulta->empresa_id;

            if (isset($data['profissional_id']) || isset($data['empresa_id'])) {
                $this->validarProfissionalVinculadoEmpresa($profissionalId, $empresaId);
            }

            // Se alterou data_hora ou paciente, validar conflito do paciente
            if (isset($data['data_hora']) || isset($data['paciente_id'])) {
                $pacienteId = $data['paciente_id'] ?? $consulta->paciente_id;
                $dataHora = $data['data_hora'] ?? $consulta->data_hora;
                $this->validarConflitoPaciente($pacienteId, $dataHora, $id);
            }

            // Se alterou data_hora ou profissional, validar conflito do profissional
            if (isset($data['data_hora']) || isset($data['profissional_id'])) {
                $dataHora = $data['data_hora'] ?? $consulta->data_hora;
                $this->validarConflitoProfissional($profissionalId, $dataHora, $id);
            }

            $statusAntigo = $consulta->status;
            $consultaAtualizada = $this->repository->update($id, $data);

            Log::info('Consulta atualizada', [
                'consulta_id' => $id,
                'status_anterior' => $statusAntigo,
                'status_novo' => $consultaAtualizada->status ?? null,
                'alteracoes' => array_keys($data),
            ]);

            return $consultaAtualizada;
        } catch (Exception $e) {
            Log::error('Erro ao atualizar consulta', [
                'consulta_id' => $id,
                'error' => $e->getMessage(),
            ]);
            throw new Exception($e->getMessage(), (int) $e->getCode());
        }
    }

    /**
     * Deletar consulta
     */
    public function deleteConsulta($id)
    {
        try {
            return $this->repository->delete($id);
        } catch (Exception $e) {
            throw new Exception('Erro ao deletar consulta: ' . $e->getMessage());
        }
    }
}
