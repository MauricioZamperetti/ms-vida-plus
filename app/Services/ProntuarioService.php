<?php

namespace App\Services;

use App\Repositories\ProntuarioRepository;
use App\Models\Prontuario;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ProntuarioService
{
    public function __construct(protected ProntuarioRepository $repository) {}

    public function getAllProntuarios(array $filters = [], User $user): Collection
    {
        // Admin vê todos
        if ($user->hasRole('admin')) {
            return $this->repository->all($filters);
        }

        // Profissional vê todos os prontuários (para atender pacientes)
        if ($user->hasRole('profissional')) {
            return $this->repository->all($filters);
        }

        // Paciente vê apenas seu próprio prontuário
        if ($user->hasRole('paciente')) {
            $paciente = $user->paciente;
            if (!$paciente) {
                return collect();
            }
            $filters['paciente_id'] = $paciente->id;
            return $this->repository->all($filters);
        }

        return collect();
    }

    public function getProntuarioById(int $id, User $user): ?Prontuario
    {
        $prontuario = $this->repository->find($id);

        if (!$prontuario) {
            return null;
        }

        // Verificar acesso
        $this->verificarAcessoLeitura($prontuario, $user);

        return $prontuario;
    }

    public function createProntuario(array $data, User $user): Prontuario
    {
        // Apenas profissionais e admin podem criar prontuários
        if (!$user->hasRole(['admin', 'profissional'])) {
            throw new AccessDeniedHttpException('Apenas profissionais podem criar prontuários.');
        }

        // Se for profissional, usar o ID do profissional logado
        if ($user->hasRole('profissional')) {
            $profissional = $user->profissional;
            if (!$profissional) {
                throw new InvalidArgumentException('Usuário não possui perfil de profissional vinculado.');
            }
            $data['profissional_id'] = $profissional->id;
        }

        return $this->repository->create($data);
    }

    public function updateProntuario(int $id, array $data, User $user): ?Prontuario
    {
        $prontuario = $this->repository->find($id);

        if (!$prontuario) {
            return null;
        }

        // Verificar permissão de edição
        $this->verificarAcessoEdicao($prontuario, $user);

        // Profissional não pode alterar o profissional_id (só admin)
        if ($user->hasRole('profissional') && !$user->hasRole('admin')) {
            unset($data['profissional_id']);
        }

        return $this->repository->update($id, $data);
    }

    public function deleteProntuario(int $id, User $user): bool
    {
        $prontuario = $this->repository->find($id);

        if (!$prontuario) {
            return false;
        }

        // Apenas admin pode deletar
        if (!$user->hasRole('admin')) {
            throw new AccessDeniedHttpException('Apenas administradores podem excluir prontuários.');
        }

        return $this->repository->delete($id);
    }

    public function getProntuariosByPaciente(int $pacienteId, User $user): Collection
    {
        // Admin e profissional podem ver qualquer paciente
        if ($user->hasRole(['admin', 'profissional'])) {
            return $this->repository->getByPaciente($pacienteId);
        }

        // Paciente só pode ver o próprio
        if ($user->hasRole('paciente')) {
            $paciente = $user->paciente;
            if (!$paciente || $paciente->id !== $pacienteId) {
                throw new AccessDeniedHttpException('Você só pode visualizar seu próprio prontuário.');
            }
            return $this->repository->getByPaciente($pacienteId);
        }

        throw new AccessDeniedHttpException('Acesso negado.');
    }

    private function verificarAcessoLeitura(Prontuario $prontuario, User $user): void
    {
        // Admin vê tudo
        if ($user->hasRole('admin')) {
            return;
        }

        // Profissional vê todos (para atender pacientes)
        if ($user->hasRole('profissional')) {
            return;
        }

        // Paciente só vê o próprio
        if ($user->hasRole('paciente')) {
            $paciente = $user->paciente;
            if (!$paciente || $paciente->id !== $prontuario->paciente_id) {
                throw new AccessDeniedHttpException('Você só pode visualizar seu próprio prontuário.');
            }
            return;
        }

        throw new AccessDeniedHttpException('Acesso negado.');
    }

    private function verificarAcessoEdicao(Prontuario $prontuario, User $user): void
    {
        // Admin pode editar tudo
        if ($user->hasRole('admin')) {
            return;
        }

        // Profissional só pode editar os próprios registros
        if ($user->hasRole('profissional')) {
            $profissional = $user->profissional;
            if (!$profissional || $profissional->id !== $prontuario->profissional_id) {
                throw new AccessDeniedHttpException('Você só pode editar registros criados por você.');
            }
            return;
        }

        throw new AccessDeniedHttpException('Apenas profissionais e administradores podem editar prontuários.');
    }
}
