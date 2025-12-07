<?php

namespace App\Repositories;

use App\Models\Profissional;

class ProfissionalRepository
{
    public function __construct(private Profissional $model)
    {
    }

    /**
     * Obter todos os profissionais
     */
    public function all()
    {
        return $this->model->with('especializacoes', 'empresas')->get();
    }

    /**
     * Obter profissional por ID
     */
    public function findById($id)
    {
        return $this->model->with('especializacoes', 'empresas')->find($id);
    }

    /**
     * Criar novo profissional
     */
    public function create(array $data)
    {
        $especializacoes = $data['especializacao_ids'] ?? [];
        $empresas = $data['empresa_ids'] ?? [];
        unset($data['especializacao_ids'], $data['empresa_ids']);

        $profissional = $this->model->create($data);

        if (!empty($especializacoes)) {
            $profissional->especializacoes()->attach($especializacoes);
        }

        if (!empty($empresas)) {
            $profissional->empresas()->attach($empresas);
        }

        return $profissional->load('especializacoes', 'empresas');
    }

    /**
     * Atualizar profissional
     */
    public function update($id, array $data)
    {
        $profissional = $this->findById($id);

        if (!$profissional) {
            return null;
        }

        $especializacoes = $data['especializacao_ids'] ?? null;
        $empresas = $data['empresa_ids'] ?? null;
        unset($data['especializacao_ids'], $data['empresa_ids']);

        $profissional->update($data);

        if ($especializacoes !== null) {
            $profissional->especializacoes()->sync($especializacoes);
        }

        if ($empresas !== null) {
            $profissional->empresas()->sync($empresas);
        }

        return $profissional->load('especializacoes', 'empresas');
    }    /**
     * Deletar profissional
     */
    public function delete($id)
    {
        $profissional = $this->findById($id);
        
        if ($profissional) {
            $profissional->especializacoes()->detach();
            $profissional->empresas()->detach();
            $profissional->delete();
        }

        return $profissional;
    }

    /**
     * Buscar profissional por email
     */
    public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Buscar profissional por CPF
     */
    public function findByCpf($cpf)
    {
        return $this->model->where('cpf', $cpf)->first();
    }
}
