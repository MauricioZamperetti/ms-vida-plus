<?php

namespace App\Http\Controllers;

use App\Services\ExameTipoService;
use App\Http\Requests\StoreExameTipoRequest;
use App\Http\Requests\UpdateExameTipoRequest;
use Illuminate\Http\JsonResponse;

class ExameTipoController extends Controller
{
    public function __construct(protected ExameTipoService $service) {}

    public function index(): JsonResponse
    {
        $exameTipos = $this->service->getAllExameTipos();

        return response()->json([
            'success' => true,
            'data' => $exameTipos
        ]);
    }

    public function store(StoreExameTipoRequest $request): JsonResponse
    {
        $exameTipo = $this->service->createExameTipo($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tipo de exame criado com sucesso',
            'data' => $exameTipo
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $exameTipo = $this->service->getExameTipoById($id);

        if (!$exameTipo) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo de exame não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $exameTipo
        ]);
    }

    public function update(UpdateExameTipoRequest $request, int $id): JsonResponse
    {
        $exameTipo = $this->service->updateExameTipo($id, $request->validated());

        if (!$exameTipo) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo de exame não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tipo de exame atualizado com sucesso',
            'data' => $exameTipo
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->deleteExameTipo($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo de exame não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tipo de exame excluído com sucesso'
        ]);
    }
}
