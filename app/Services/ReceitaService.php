<?php

namespace App\Services;

use App\Repositories\ReceitaRepository;
use App\Models\Consulta;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class ReceitaService
{
    public function __construct(private ReceitaRepository $repository) {}

    /**
     * Obter todas as receitas com filtros opcionais
     */
    public function getAllReceitas(array $filters = []): Collection
    {
        try {
            return $this->repository->all($filters);
        } catch (Exception $e) {
            throw new Exception('Erro ao buscar receitas: ' . $e->getMessage());
        }
    }

    /**
     * Obter receita por ID
     */
    public function getReceitaById(int $id)
    {
        try {
            $receita = $this->repository->findById($id);
            
            if (!$receita) {
                throw new Exception('Receita não encontrada', 404);
            }

            return $receita;
        } catch (Exception $e) {
            throw new Exception('Erro ao buscar receita: ' . $e->getMessage(), $e->getCode());
        }
    }

    /**
     * Criar receita
     */
    public function createReceita(array $data)
    {
        try {
            // Validar se a consulta existe
            $consulta = Consulta::find($data['consulta_id']);
            if (!$consulta) {
                throw new Exception('Consulta não encontrada', 404);
            }

            return $this->repository->create($data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), $e->getCode() ?: 422);
        }
    }

    /**
     * Obter receitas por consulta
     */
    public function getReceitasByConsultaId(int $consultaId): Collection
    {
        try {
            $consulta = Consulta::find($consultaId);
            if (!$consulta) {
                throw new Exception('Consulta não encontrada', 404);
            }

            return $this->repository->findByConsultaId($consultaId);
        } catch (Exception $e) {
            throw new Exception('Erro ao buscar receitas: ' . $e->getMessage());
        }
    }
}
