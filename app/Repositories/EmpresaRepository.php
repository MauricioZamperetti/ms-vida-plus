<?php

namespace App\Repositories;

use App\Models\Empresa;

class EmpresaRepository
{
    public function __construct(private Empresa $model)
    {
    }

    /**
     * Obter todas as empresas
     */
    public function all()
    {
        return $this->model->with('profissionais')->get();
    }

    /**
     * Obter empresa por ID
     */
    public function findById($id)
    {
        return $this->model->with('profissionais')->find($id);
    }

    /**
     * Criar nova empresa
     */
    public function create(array $data)
    {
        $profissionais = $data['profissional_ids'] ?? [];
        unset($data['profissional_ids']);

        $empresa = $this->model->create($data);

        if (!empty($profissionais)) {
            $empresa->profissionais()->attach($profissionais);
        }

        return $empresa->load('profissionais');
    }

    /**
     * Atualizar empresa
     */
    public function update($id, array $data)
    {
        $empresa = $this->model->find($id);

        if (!$empresa) {
            throw new \Exception('Empresa não encontrada', 404);
        }

        $profissionais = $data['profissional_ids'] ?? null;
        unset($data['profissional_ids']);

        $empresa->update($data);

        if ($profissionais !== null) {
            $empresa->profissionais()->sync($profissionais);
        }

        return $empresa->load('profissionais');
    }

    /**
     * Deletar empresa
     */
    public function delete($id)
    {
        $empresa = $this->model->find($id);

        if (!$empresa) {
            throw new \Exception('Empresa não encontrada', 404);
        }

        $empresa->profissionais()->detach();
        return $empresa->delete();
    }

    /**
     * Encontrar por CNPJ
     */
    public function findByCnpj($cnpj)
    {
        return $this->model->where('cnpj', $cnpj)->first();
    }

    /**
     * Encontrar por email
     */
    public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }
}
