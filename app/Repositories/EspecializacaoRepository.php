<?php

namespace App\Repositories;

use App\Models\Especializacao;

class EspecializacaoRepository
{
    public function __construct(private Especializacao $model)
    {
    }

    /**
     * Obter todas as especializações
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Obter especialização por ID
     */
    public function findById($id)
    {
        return $this->model->find($id);
    }

    /**
     * Criar nova especialização
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Atualizar especialização
     */
    public function update($id, array $data)
    {
        $especializacao = $this->findById($id);
        
        if ($especializacao) {
            $especializacao->update($data);
        }

        return $especializacao;
    }

    /**
     * Deletar especialização
     */
    public function delete($id)
    {
        $especializacao = $this->findById($id);
        
        if ($especializacao) {
            $especializacao->delete();
        }

        return $especializacao;
    }

    /**
     * Buscar especialização por nome
     */
    public function findByNome($nome)
    {
        return $this->model->where('nome', $nome)->first();
    }
}
