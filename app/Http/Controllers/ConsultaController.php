<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterConsultaRequest;
use App\Http\Requests\StoreConsultaRequest;
use App\Http\Requests\UpdateConsultaRequest;
use App\Services\ConsultaService;

class ConsultaController extends Controller
{
    public function __construct(private ConsultaService $service)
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
     */
    public function index(FilterConsultaRequest $request)
    {
        try {
            $consultas = $this->service->getAllConsultas($request->filters());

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
}
