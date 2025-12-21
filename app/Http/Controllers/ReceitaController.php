<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReceitaRequest;
use App\Services\ReceitaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ReceitaController extends Controller
{
    public function __construct(private ReceitaService $service) {}

    /**
     * Listar receitas
     * Pacientes veem apenas suas próprias receitas
     */
    public function index(): JsonResponse
    {
        try {
            $filters = [];

            // Se o usuário é paciente, filtrar apenas suas receitas
            if (auth()->user()->hasRole('paciente')) {
                $paciente = auth()->user()->paciente;
                if ($paciente) {
                    $filters['paciente_id'] = $paciente->id;
                }
            }

            $receitas = $this->service->getAllReceitas($filters);

            return response()->json([
                'success' => true,
                'data' => $receitas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibir receita específica
     * Pacientes veem apenas suas próprias receitas
     */
    public function show(int $id): JsonResponse
    {
        try {
            $receita = $this->service->getReceitaById($id);

            // Se o usuário é paciente, verificar se é sua receita
            if (auth()->user()->hasRole('paciente')) {
                $paciente = auth()->user()->paciente;
                if (!$paciente || $receita->consulta->paciente_id !== $paciente->id) {
                    Log::warning('Tentativa de acesso não autorizado a receita', [
                        'user_id' => auth()->id(),
                        'receita_id' => $id,
                        'paciente_id' => $paciente->id ?? null,
                        'receita_paciente_id' => $receita->consulta->paciente_id,
                    ]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Você não tem permissão para visualizar esta receita'
                    ], 403);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $receita
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao exibir receita', [
                'receita_id' => $id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);
            $code = $e->getCode() ?: 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $code);
        }
    }

    /**
     * Criar receita
     * Apenas profissionais podem criar receitas
     */
    public function store(StoreReceitaRequest $request): JsonResponse
    {
        try {
            $receita = $this->service->createReceita($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Receita criada com sucesso',
                'data' => $receita
            ], 201);
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $code);
        }
    }
}
