<?php

namespace App\Repositories;

use App\Models\Paciente;

class PacienteRepository
{
    public function __construct(private Paciente $model)
    {
    }

    /**
     * Obter todos os pacientes
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Obter paciente por ID
     */
    public function findById($id)
    {
        return $this->model->find($id);
    }

    /**
     * Criar novo paciente
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Atualizar paciente
     */
    public function update($id, array $data)
    {
        $paciente = $this->findById($id);
        if ($paciente) {
            $paciente->update($data);
        }
        return $paciente;
    }

    /**
     * Deletar paciente
     */
    public function delete($id)
    {
        $paciente = $this->findById($id);
        if ($paciente) {
            $paciente->delete();
        }
        return $paciente;
    }

    /**
     * Buscar paciente por email
     */
    public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Buscar paciente por CPF
     */
    public function findByCpf($cpf)
    {
        return $this->model->where('cpf', $cpf)->first();
    }
}
