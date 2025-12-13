<?php

namespace App\Services;

use App\Enums\StatusAgendamento;
use App\Models\Consulta;
use App\Models\User;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ConsultaStatusService
{
    /**
     * Atualizar status da consulta
     * Paciente pode cancelar (status 3)
     * Profissional pode finalizar (status 2)
     */
    public function updateStatus(Consulta $consulta, int $novoStatus, User $user): Consulta
    {
        // Validar se o novo status é válido
        if (!in_array($novoStatus, StatusAgendamento::values())) {
            throw new InvalidArgumentException('Status inválido. Valores válidos: 1 (agendado), 2 (finalizado), 3 (cancelado)');
        }

        // Não permitir voltar de cancelado ou finalizado para agendado
        if ($consulta->status->value !== 1 && $novoStatus === 1) {
            throw new InvalidArgumentException('Não é possível voltar a agendado após cancelamento ou finalização.');
        }

        // Paciente só pode cancelar (status 3)
        if ($user->hasRole('paciente')) {
            if ($novoStatus !== 3) {
                throw new AccessDeniedHttpException('Paciente só pode cancelar agendamentos.');
            }
            // Verificar se é seu próprio agendamento
            $paciente = $user->paciente;
            if ($paciente && $consulta->paciente_id !== $paciente->id) {
                throw new AccessDeniedHttpException('Você só pode cancelar seus próprios agendamentos.');
            }
        }
        // Profissional só pode finalizar (status 2)
        elseif ($user->hasRole('profissional')) {
            if ($novoStatus !== 2) {
                throw new AccessDeniedHttpException('Profissional só pode finalizar agendamentos.');
            }
            // Verificar se é seu agendamento
            $profissional = $user->profissional;
            if ($profissional && $consulta->profissional_id !== $profissional->id) {
                throw new AccessDeniedHttpException('Você só pode finalizar seus próprios agendamentos.');
            }
        }
        // Admin pode fazer qualquer coisa
        elseif (!$user->hasRole('admin')) {
            throw new AccessDeniedHttpException('Acesso negado.');
        }

        $consulta->status = StatusAgendamento::from($novoStatus);
        $consulta->save();

        return $consulta->load('paciente', 'profissional', 'empresa');
    }
}
