<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfissionalRequest;
use App\Http\Requests\UpdateProfissionalRequest;
use App\Services\ProfissionalService;
use Illuminate\Http\JsonResponse;
use Exception;

class ProfissionalController extends Controller
{
    public function __construct(private ProfissionalService $service)
    {
    }

    /**
     * Listar todos os profissionais
     */
    public function index(): JsonResponse
    {
        try {
            $profissionais = $this->service->getAllProfissionais();
            return response()->json([
                'success' => true,
                'data' => $profissionais
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibir um profissional específico
     */
    public function show($id): JsonResponse
    {
        try {
            $profissional = $this->service->getProfissionalById($id);
            return response()->json([
                'success' => true,
                'data' => $profissional
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Criar novo profissional - apenas admin
     */
    public function store(StoreProfissionalRequest $request): JsonResponse
    {
        try {
            $profissional = $this->service->createProfissional($request->validated());
            
            $response = [
                'success' => true,
                'message' => 'Profissional criado com sucesso',
                'data' => $profissional,
            ];

            // Incluir senha gerada se existir
            if (isset($profissional->senha_gerada)) {
                $response['credenciais'] = [
                    'email' => $profissional->email,
                    'senha' => $profissional->senha_gerada,
                ];
                unset($profissional->senha_gerada);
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
     * Atualizar um profissional - apenas admin
     */
    public function update(UpdateProfissionalRequest $request, $id): JsonResponse
    {
        try {
            $profissional = $this->service->updateProfissional($id, $request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Profissional atualizado com sucesso',
                'data' => $profissional
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }

    /**
     * Deletar um profissional - apenas admin
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->service->deleteProfissional($id);
            return response()->json([
                'success' => true,
                'message' => 'Profissional deletado com sucesso'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], (int)$e->getCode() ?: 500);
        }
    }
}
