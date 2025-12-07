<?php

namespace App\Services;

use App\Repositories\EmpresaRepository;
use Exception;

class EmpresaService
{
    public function __construct(private EmpresaRepository $repository)
    {
    }

    /**
     * Obter todas as empresas
     */
    public function getAllEmpresas()
    {
        return $this->repository->all();
    }

    /**
     * Obter empresa por ID
     */
    public function getEmpresaById($id)
    {
        $empresa = $this->repository->findById($id);

        if (!$empresa) {
            throw new Exception('Empresa não encontrada', 404);
        }

        return $empresa;
    }

    /**
     * Criar nova empresa
     */
    public function createEmpresa(array $data)
    {
        // Validar CNPJ único
        if ($this->repository->findByCnpj($data['cnpj'])) {
            throw new Exception('Este CNPJ já está registrado', 400);
        }

        // Validar email único
        if ($this->repository->findByEmail($data['email'])) {
            throw new Exception('Este email já está registrado', 400);
        }

        return $this->repository->create($data);
    }

    /**
     * Atualizar empresa
     */
    public function updateEmpresa($id, array $data)
    {
        $empresa = $this->repository->findById($id);

        if (!$empresa) {
            throw new Exception('Empresa não encontrada', 404);
        }

        // Validar CNPJ único se for alterado
        if (isset($data['cnpj']) && $data['cnpj'] !== $empresa->cnpj) {
            if ($this->repository->findByCnpj($data['cnpj'])) {
                throw new Exception('Este CNPJ já está registrado', 400);
            }
        }

        // Validar email único se for alterado
        if (isset($data['email']) && $data['email'] !== $empresa->email) {
            if ($this->repository->findByEmail($data['email'])) {
                throw new Exception('Este email já está registrado', 400);
            }
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Deletar empresa
     */
    public function deleteEmpresa($id)
    {
        return $this->repository->delete($id);
    }
}
