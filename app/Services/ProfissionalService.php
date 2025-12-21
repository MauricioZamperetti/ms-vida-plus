<?php

namespace App\Services;

use App\Repositories\ProfissionalRepository;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Log;

class ProfissionalService
{
    public function __construct(private ProfissionalRepository $repository)
    {
    }

    /**
     * Obter todos os profissionais
     */
    public function getAllProfissionais()
    {
        return $this->repository->all();
    }

    /**
     * Obter profissional por ID
     */
    public function getProfissionalById($id)
    {
        $profissional = $this->repository->findById($id);
        
        if (!$profissional) {
            throw new Exception('Profissional não encontrado', 404);
        }

        return $profissional;
    }

    /**
     * Criar novo profissional
     */
    public function createProfissional(array $data)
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

            // Criar usuário para o profissional
            $user = User::create([
                'name' => $data['nome'],
                'email' => $data['email'],
                'password' => Hash::make($senhaOriginal),
            ]);

            // Atribuir role de profissional
            $user->assignRole('profissional');

            // Vincular user_id ao profissional
            $data['user_id'] = $user->id;

            // Remover password dos dados do profissional (não é campo do profissional)
            unset($data['password']);

            $profissional = $this->repository->create($data);

            Log::info('Novo profissional criado', [
                'profissional_id' => $profissional->id,
                'user_id' => $user->id,
                'email' => $user->email,
                'cpf' => $data['cpf'],
                'especialidades' => $data['especialidades'] ?? [],
            ]);

            // Adicionar senha gerada ao retorno para informar ao admin
            $profissional->senha_gerada = $senhaOriginal;

            return $profissional;
        });
    }

    /**
     * Atualizar profissional
     */
    public function updateProfissional($id, array $data)
    {
        $profissional = $this->getProfissionalById($id);

        // Validar email se foi alterado
        if (isset($data['email']) && $data['email'] !== $profissional->email) {
            if ($this->repository->findByEmail($data['email'])) {
                throw new Exception('Email já registrado', 422);
            }
        }

        // Validar CPF se foi alterado
        if (isset($data['cpf']) && $data['cpf'] !== $profissional->cpf) {
            if ($this->repository->findByCpf($data['cpf'])) {
                throw new Exception('CPF já registrado', 422);
            }
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Deletar profissional
     */
    public function deleteProfissional($id)
    {
        $profissional = $this->getProfissionalById($id);
        return $this->repository->delete($id);
    }
}
