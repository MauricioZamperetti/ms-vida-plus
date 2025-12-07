<?php

namespace App\Services;

use App\Repositories\EspecializacaoRepository;
use Exception;

class EspecializacaoService
{
    public function __construct(private EspecializacaoRepository $repository)
    {
    }

    /**
     * Obter todas as especializações
     */
    public function getAllEspecializacoes()
    {
        return $this->repository->all();
    }

    /**
     * Obter especialização por ID
     */
    public function getEspecializacaoById($id)
    {
        $especializacao = $this->repository->findById($id);
        
        if (!$especializacao) {
            throw new Exception('Especialização não encontrada', 404);
        }

        return $especializacao;
    }

    /**
     * Criar nova especialização
     */
    public function createEspecializacao(array $data)
    {
        if ($this->repository->findByNome($data['nome'])) {
            throw new Exception('Especialização já existe', 422);
        }

        return $this->repository->create($data);
    }

    /**
     * Atualizar especialização
     */
    public function updateEspecializacao($id, array $data)
    {
        $especializacao = $this->getEspecializacaoById($id);

        if (isset($data['nome']) && $data['nome'] !== $especializacao->nome) {
            if ($this->repository->findByNome($data['nome'])) {
                throw new Exception('Especialização já existe', 422);
            }
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Deletar especialização
     */
    public function deleteEspecializacao($id)
    {
        $especializacao = $this->getEspecializacaoById($id);
        return $this->repository->delete($id);
    }
}
