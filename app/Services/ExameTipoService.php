<?php

namespace App\Services;

use App\Repositories\ExameTipoRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Models\ExameTipo;

class ExameTipoService
{
    public function __construct(protected ExameTipoRepository $repository) {}

    public function getAllExameTipos(): Collection
    {
        return $this->repository->all();
    }

    public function getExameTipoById(int $id): ?ExameTipo
    {
        return $this->repository->find($id);
    }

    public function createExameTipo(array $data): ExameTipo
    {
        return $this->repository->create($data);
    }

    public function updateExameTipo(int $id, array $data): ?ExameTipo
    {
        return $this->repository->update($id, $data);
    }

    public function deleteExameTipo(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
