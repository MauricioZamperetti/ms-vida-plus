<?php

namespace App\Services;

use App\Repositories\PacienteRepository;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Log;

class PacienteService
{
    public function __construct(private PacienteRepository $repository)
    {
    }

    /**
     * Obter todos os pacientes
     */
    public function getAllPacientes()
    {
        return $this->repository->all();
    }

    /**
     * Obter paciente por ID
     */
    public function getPacienteById($id)
    {
        $paciente = $this->repository->findById($id);
        
        if (!$paciente) {
            throw new Exception('Paciente não encontrado', 404);
        }

        return $paciente;
    }

    /**
     * Criar novo paciente
     */
    public function createPaciente(array $data)
    {
        // Validar dados duplicados
        if ($this->repository->findByEmail($data['email'])) {
            throw new Exception('Email já registrado', 422);
        }

        if ($this->repository->findByCpf($data['cpf'])) {
            throw new Exception('CPF já registrado', 422);
        }

        // Verificar se já existe um usuário com este email
        if (User::where('email', $data['email'])->exists()) {
            throw new Exception('Já existe um usuário com este email', 422);
        }

        return DB::transaction(function () use ($data) {
            // Gerar senha aleatória ou usar a fornecida
            $senhaOriginal = $data['password'] ?? Str::random(10);

            // Criar usuário para o paciente
            $user = User::create([
                'name' => $data['nome'],
                'email' => $data['email'],
                'password' => Hash::make($senhaOriginal),
            ]);

            // Atribuir role de paciente
            $user->assignRole('paciente');

            // Remover password dos dados do paciente (não é campo do paciente)
            unset($data['password']);

            $paciente = $this->repository->create($data);

            Log::info('Novo paciente criado', [
                'paciente_id' => $paciente->id,
                'user_id' => $user->id,
                'email' => $user->email,
                'cpf' => $data['cpf'],
            ]);

            // Adicionar senha gerada ao retorno para informar ao admin
            $paciente->senha_gerada = $senhaOriginal;

            return $paciente;
        });
    }

    /**
     * Atualizar paciente
     */
    public function updatePaciente($id, array $data)
    {
        $paciente = $this->getPacienteById($id);

        // Validar email se foi alterado
        if (isset($data['email']) && $data['email'] !== $paciente->email) {
            if ($this->repository->findByEmail($data['email'])) {
                throw new Exception('Email já registrado', 422);
            }
        }

        // Validar CPF se foi alterado
        if (isset($data['cpf']) && $data['cpf'] !== $paciente->cpf) {
            if ($this->repository->findByCpf($data['cpf'])) {
                throw new Exception('CPF já registrado', 422);
            }
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Deletar paciente
     */
    public function deletePaciente($id)
    {
        $paciente = $this->getPacienteById($id);
        return $this->repository->delete($id);
    }
}
