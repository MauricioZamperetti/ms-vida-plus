<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Requests\UpdateEmpresaRequest;
use App\Services\EmpresaService;
use Illuminate\Http\JsonResponse;
use Exception;

class EmpresaController extends Controller
{
    public function __construct(private EmpresaService $service)
    {
    }

    /**
     * Listar todas as empresas
     */
    public function index(): JsonResponse
    {
        try {
            $empresas = $this->service->getAllEmpresas();
            return response()->json([
                'success' => true,
                'data' => $empresas
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibir uma empresa específica
     */
    public function show($id): JsonResponse
    {
        try {
            $empresa = $this->service->getEmpresaById($id);
            return response()->json([
                'success' => true,
                'data' => $empresa
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Criar nova empresa - apenas admin
     */
    public function store(StoreEmpresaRequest $request): JsonResponse
    {
        try {
            $empresa = $this->service->createEmpresa($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Empresa criada com sucesso',
                'data' => $empresa
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Atualizar uma empresa - apenas admin
     */
    public function update(UpdateEmpresaRequest $request, $id): JsonResponse
    {
        try {
            $empresa = $this->service->updateEmpresa($id, $request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Empresa atualizada com sucesso',
                'data' => $empresa
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Deletar uma empresa - apenas admin
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->service->deleteEmpresa($id);
            return response()->json([
                'success' => true,
                'message' => 'Empresa deletada com sucesso'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }
}
