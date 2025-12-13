<?php

namespace App\Services;

use App\Enums\StatusAgendamento;
use App\Models\Exame;
use App\Models\User;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ExameStatusService
{
    /**
     * Atualizar status do exame
     * Paciente pode cancelar (status 3)
     * Profissional pode finalizar (status 2)
     */
    public function updateStatus(Exame $exame, int $novoStatus, User $user): Exame
    {
        // Validar se o novo status é válido
        if (!in_array($novoStatus, StatusAgendamento::values())) {
            throw new InvalidArgumentException('Status inválido. Valores válidos: 1 (agendado), 2 (finalizado), 3 (cancelado)');
        }

        // Não permitir voltar de cancelado ou finalizado para agendado
        if ($exame->status->value !== 1 && $novoStatus === 1) {
            throw new InvalidArgumentException('Não é possível voltar a agendado após cancelamento ou finalização.');
        }

        // Paciente só pode cancelar (status 3)
        if ($user->hasRole('paciente')) {
            if ($novoStatus !== 3) {
                throw new AccessDeniedHttpException('Paciente só pode cancelar agendamentos.');
            }
            // Verificar se é seu próprio agendamento
            $paciente = $user->paciente;
            if ($paciente && $exame->paciente_id !== $paciente->id) {
                throw new AccessDeniedHttpException('Você só pode cancelar seus próprios agendamentos.');
            }
        }
        // Profissional só pode finalizar (status 2)
        elseif ($user->hasRole('profissional')) {
            if ($novoStatus !== 2) {
                throw new AccessDeniedHttpException('Profissional só pode finalizar agendamentos.');
            }
            // Qualquer profissional pode finalizar (não há relação N:N com exames)
        }
        // Admin pode fazer qualquer coisa
        elseif (!$user->hasRole('admin')) {
            throw new AccessDeniedHttpException('Acesso negado.');
        }

        $exame->status = StatusAgendamento::from($novoStatus);
        $exame->save();

        return $exame->load('paciente', 'empresa', 'exameTipo');
    }
}
