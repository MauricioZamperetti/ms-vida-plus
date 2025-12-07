<?php

namespace App\Repositories;

use App\Models\ExameTipo;
use Illuminate\Database\Eloquent\Collection;

class ExameTipoRepository
{
    public function __construct(protected ExameTipo $model) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?ExameTipo
    {
        return $this->model->find($id);
    }

    public function create(array $data): ExameTipo
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?ExameTipo
    {
        $exameTipo = $this->find($id);

        if (!$exameTipo) {
            return null;
        }

        $exameTipo->update($data);

        return $exameTipo;
    }

    public function delete(int $id): bool
    {
        $exameTipo = $this->find($id);

        if (!$exameTipo) {
            return false;
        }

        return $exameTipo->delete();
    }
}
