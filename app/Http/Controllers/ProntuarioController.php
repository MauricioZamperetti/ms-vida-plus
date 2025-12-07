<?php

namespace App\Http\Controllers;

use App\Services\ProntuarioService;
use App\Http\Requests\StoreProntuarioRequest;
use App\Http\Requests\UpdateProntuarioRequest;
use App\Http\Requests\FilterProntuarioRequest;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ProntuarioController extends Controller
{
    public function __construct(protected ProntuarioService $service) {}

    public function index(FilterProntuarioRequest $request): JsonResponse
    {
        try {
            $filters = $request->validated();
            $user = auth()->user();
            $prontuarios = $this->service->getAllProntuarios($filters, $user);

            return response()->json([
                'success' => true,
                'data' => $prontuarios
            ]);
        } catch (AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }

    public function store(StoreProntuarioRequest $request): JsonResponse
    {
        try {
            $user = auth()->user();
            $prontuario = $this->service->createProntuario($request->validated(), $user);

            return response()->json([
                'success' => true,
                'message' => 'Prontuário criado com sucesso',
                'data' => $prontuario
            ], 201);
        } catch (AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $user = auth()->user();
            $prontuario = $this->service->getProntuarioById($id, $user);

            if (!$prontuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prontuário não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $prontuario
            ]);
        } catch (AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }

    public function update(UpdateProntuarioRequest $request, int $id): JsonResponse
    {
        try {
            $user = auth()->user();
            $prontuario = $this->service->updateProntuario($id, $request->validated(), $user);

            if (!$prontuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prontuário não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Prontuário atualizado com sucesso',
                'data' => $prontuario
            ]);
        } catch (AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $user = auth()->user();
            $deleted = $this->service->deleteProntuario($id, $user);

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prontuário não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Prontuário excluído com sucesso'
            ]);
        } catch (AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }

    /**
     * Buscar histórico de prontuários por paciente
     */
    public function porPaciente(int $pacienteId): JsonResponse
    {
        try {
            $user = auth()->user();
            $prontuarios = $this->service->getProntuariosByPaciente($pacienteId, $user);

            return response()->json([
                'success' => true,
                'data' => $prontuarios
            ]);
        } catch (AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }
}
