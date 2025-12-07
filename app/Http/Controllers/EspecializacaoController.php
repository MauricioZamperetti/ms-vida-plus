<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEspecializacaoRequest;
use App\Http\Requests\UpdateEspecializacaoRequest;
use App\Services\EspecializacaoService;
use Illuminate\Http\JsonResponse;
use Exception;

class EspecializacaoController extends Controller
{
    public function __construct(private EspecializacaoService $service)
    {
    }

    /**
     * Listar todas as especializações
     */
    public function index(): JsonResponse
    {
        try {
            $especializacoes = $this->service->getAllEspecializacoes();
            return response()->json([
                'success' => true,
                'data' => $especializacoes
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibir uma especialização específica
     */
    public function show($id): JsonResponse
    {
        try {
            $especializacao = $this->service->getEspecializacaoById($id);
            return response()->json([
                'success' => true,
                'data' => $especializacao
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Criar nova especialização - apenas admin
     */
    public function store(StoreEspecializacaoRequest $request): JsonResponse
    {
        try {
            $especializacao = $this->service->createEspecializacao($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Especialização criada com sucesso',
                'data' => $especializacao
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Atualizar uma especialização - apenas admin
     */
    public function update(UpdateEspecializacaoRequest $request, $id): JsonResponse
    {
        try {
            $especializacao = $this->service->updateEspecializacao($id, $request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Especialização atualizada com sucesso',
                'data' => $especializacao
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Deletar uma especialização - apenas admin
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->service->deleteEspecializacao($id);
            return response()->json([
                'success' => true,
                'message' => 'Especialização deletada com sucesso'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }
}
