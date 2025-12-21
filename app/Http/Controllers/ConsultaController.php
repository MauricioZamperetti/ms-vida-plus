<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterConsultaRequest;
use App\Http\Requests\StoreConsultaRequest;
use App\Http\Requests\UpdateConsultaRequest;
use App\Http\Requests\UpdateConsultaStatusRequest;
use App\Services\ConsultaService;
use App\Services\ConsultaStatusService;
use Illuminate\Support\Facades\Log;

class ConsultaController extends Controller
{
    public function __construct(
        private ConsultaService $service,
        private ConsultaStatusService $statusService
    )
    {
    }

    /**
     * Listar todas as consultas com filtros opcionais
     * 
     * Query parameters:
     * ?paciente_id=1
     * ?profissional_id=1
     * ?empresa_id=1
     * ?data_inicio=2025-01-01&data_fim=2025-12-31
     * 
     * Pacientes veem apenas suas próprias consultas
     * Profissionais veem apenas suas próprias consultas
     */
    public function index(FilterConsultaRequest $request)
    {
        try {
            $filters = $request->filters();
            
            // Se o usuário é paciente, filtrar apenas suas próprias consultas
            if (auth()->user()->hasRole('paciente')) {
                $paciente = auth()->user()->paciente;
                if ($paciente) {
                    $filters['paciente_id'] = $paciente->id;
                }
            }
            // Se o usuário é profissional, filtrar apenas suas próprias consultas
            elseif (auth()->user()->hasRole('profissional')) {
                $profissional = auth()->user()->profissional;
                if ($profissional) {
                    $filters['profissional_id'] = $profissional->id;
                }
            }
            
            $consultas = $this->service->getAllConsultas($filters);

            return response()->json([
                'status' => 'success',
                'message' => 'Consultas listadas com sucesso',
                'data' => $consultas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Criar nova consulta
     */
    public function store(StoreConsultaRequest $request)
    {
        try {
            $consulta = $this->service->createConsulta($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Consulta criada com sucesso',
                'data' => $consulta
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Exibir consulta específica
     * 
     * Pacientes veem apenas suas próprias consultas
     * Profissionais veem apenas suas próprias consultas
     */
    public function show($id)
    {
        try {
            $consulta = $this->service->getConsultaById($id);

            if (!$consulta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Consulta não encontrada'
                ], 404);
            }

            // Se o usuário é paciente, verificar se é sua consulta
            if (auth()->user()->hasRole('paciente')) {
                $paciente = auth()->user()->paciente;
                if (!$paciente || $consulta->paciente_id !== $paciente->id) {
                    Log::warning('Tentativa de acesso não autorizado a consulta', [
                        'user_id' => auth()->id(),
                        'consulta_id' => $id,
                        'paciente_id' => $paciente->id ?? null,
                        'consulta_paciente_id' => $consulta->paciente_id,
                    ]);
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Você não tem permissão para visualizar esta consulta'
                    ], 403);
                }
            }
            // Se o usuário é profissional, verificar se é sua consulta
            elseif (auth()->user()->hasRole('profissional')) {
                $profissional = auth()->user()->profissional;
                if (!$profissional || $consulta->profissional_id !== $profissional->id) {
                    Log::warning('Tentativa de acesso não autorizado a consulta', [
                        'user_id' => auth()->id(),
                        'consulta_id' => $id,
                        'profissional_id' => $profissional->id ?? null,
                        'consulta_profissional_id' => $consulta->profissional_id,
                    ]);
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Você não tem permissão para visualizar esta consulta'
                    ], 403);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Consulta recuperada com sucesso',
                'data' => $consulta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Atualizar consulta
     */
    public function update(UpdateConsultaRequest $request, $id)
    {
        try {
            $consulta = $this->service->updateConsulta($id, $request->validated());

            if (!$consulta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Consulta não encontrada'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Consulta atualizada com sucesso',
                'data' => $consulta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Deletar consulta
     */
    public function destroy($id)
    {
        try {
            $result = $this->service->deleteConsulta($id);

            if (!$result) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Consulta não encontrada'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Consulta deletada com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Atualizar status da consulta
     * 
     * Body:
     * {
     *   "status": 1 (agendado), 2 (finalizado), 3 (cancelado)
     * }
     */
    public function updateStatus(UpdateConsultaStatusRequest $request, $id)
    {
        try {
            $consulta = $this->service->getConsultaById($id);

            if (!$consulta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Consulta não encontrada',
                    'data' => null
                ], 404);
            }

            $consulta = $this->statusService->updateStatus($consulta, $request->status, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Status da consulta atualizado com sucesso',
                'data' => $consulta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ], (int)$e->getCode() ?: 500);
        }
    }
}
