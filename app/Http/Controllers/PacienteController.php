<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use App\Services\PacienteService;
use Illuminate\Http\JsonResponse;
use Exception;

class PacienteController extends Controller
{
    public function __construct(private PacienteService $service)
    {
    }

    /**
     * Listar todos os pacientes
     */
    public function index(): JsonResponse
    {
        try {
            $pacientes = $this->service->getAllPacientes();
            return response()->json([
                'success' => true,
                'data' => $pacientes
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibir um paciente específico
     */
    public function show($id): JsonResponse
    {
        try {
            $paciente = $this->service->getPacienteById($id);
            return response()->json([
                'success' => true,
                'data' => $paciente
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Criar novo paciente
     */
    public function store(StorePacienteRequest $request): JsonResponse
    {
        try {
            $paciente = $this->service->createPaciente($request->validated());
            
            $response = [
                'success' => true,
                'message' => 'Paciente criado com sucesso',
                'data' => $paciente,
            ];

            // Incluir senha gerada se existir
            if (isset($paciente->senha_gerada)) {
                $response['credenciais'] = [
                    'email' => $paciente->email,
                    'senha' => $paciente->senha_gerada,
                ];
                unset($paciente->senha_gerada);
            }

            return response()->json($response, 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Atualizar um paciente
     */
    public function update(UpdatePacienteRequest $request, $id): JsonResponse
    {
        try {
            $paciente = $this->service->updatePaciente($id, $request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Paciente atualizado com sucesso',
                'data' => $paciente
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Deletar um paciente
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->service->deletePaciente($id);
            return response()->json([
                'success' => true,
                'message' => 'Paciente deletado com sucesso'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }
}
