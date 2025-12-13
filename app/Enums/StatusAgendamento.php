<?php

namespace App\Enums;

enum StatusAgendamento: int
{
    case AGENDADO = 1;
    case FINALIZADO = 2;
    case CANCELADO = 3;

    public function label(): string
    {
        return match($this) {
            self::AGENDADO => 'Agendado',
            self::FINALIZADO => 'Finalizado',
            self::CANCELADO => 'Cancelado',
        };
    }

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
