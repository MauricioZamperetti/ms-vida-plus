<?php

namespace App\Http\Controllers;

use App\Services\ExameService;
use App\Http\Requests\StoreExameRequest;
use App\Http\Requests\UpdateExameRequest;
use App\Http\Requests\FilterExameRequest;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class ExameController extends Controller
{
    public function __construct(protected ExameService $service) {}

    public function index(FilterExameRequest $request): JsonResponse
    {
        $filters = $request->validated();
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
}
