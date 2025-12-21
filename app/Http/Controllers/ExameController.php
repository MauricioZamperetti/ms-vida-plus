<?php

namespace App\Http\Controllers;

use App\Services\ExameService;
use App\Http\Requests\StoreExameRequest;
use App\Http\Requests\UpdateExameRequest;
use App\Http\Requests\FilterExameRequest;
use App\Http\Requests\UpdateExameStatusRequest;
use App\Services\ExameStatusService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Illuminate\Support\Facades\Log;

class ExameController extends Controller
{
    public function __construct(
        protected ExameService $service,
        protected ExameStatusService $statusService
    ) {}

    public function index(FilterExameRequest $request): JsonResponse
    {
        $filters = $request->validated();
        
        // Se o usuário é paciente, filtrar apenas seus próprios exames
        if (auth()->user()->hasRole('paciente')) {
            $paciente = auth()->user()->paciente;
            if ($paciente) {
                $filters['paciente_id'] = $paciente->id;
            }
        }
        
        $exames = $this->service->getAllExames($filters);

        return response()->json([
            'success' => true,
            'data' => $exames
        ]);
    }

    public function store(StoreExameRequest $request): JsonResponse
    {
        try {
            $exame = $this->service->createExame($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Exame agendado com sucesso',
                'data' => $exame
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        $exame = $this->service->getExameById($id);

        if (!$exame) {
            return response()->json([
                'success' => false,
                'message' => 'Exame não encontrado'
            ], 404);
        }

        // Se o usuário é paciente, verificar se é seu exame
        if (auth()->user()->hasRole('paciente')) {
            $paciente = auth()->user()->paciente;
            if (!$paciente || $exame->paciente_id !== $paciente->id) {
                Log::warning('Tentativa de acesso não autorizado a exame', [
                    'user_id' => auth()->id(),
                    'exame_id' => $id,
                    'paciente_id' => $paciente->id ?? null,
                    'exame_paciente_id' => $exame->paciente_id,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Você não tem permissão para visualizar este exame'
                ], 403);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $exame
        ]);
    }

    public function update(UpdateExameRequest $request, int $id): JsonResponse
    {
        try {
            $exame = $this->service->updateExame($id, $request->validated());

            if (!$exame) {
                return response()->json([
                    'success' => false,
                    'message' => 'Exame não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Exame atualizado com sucesso',
                'data' => $exame
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->deleteExame($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Exame não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Exame cancelado com sucesso'
        ]);
    }

    /**
     * Atualizar status do exame
     * 
     * Body:
     * {
     *   "status": 1 (agendado), 2 (finalizado), 3 (cancelado)
     * }
     */
    public function updateStatus(UpdateExameStatusRequest $request, int $id): JsonResponse
    {
        try {
            $exame = $this->service->getExameById($id);

            if (!$exame) {
                return response()->json([
                    'success' => false,
                    'message' => 'Exame não encontrado',
                    'data' => null
                ], 404);
            }

            $exame = $this->statusService->updateStatus($exame, $request->status, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Status do exame atualizado com sucesso',
                'data' => $exame
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ], (int)$e->getCode() ?: 500);
        }
    }
}
