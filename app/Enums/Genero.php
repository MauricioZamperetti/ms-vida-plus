<?php

namespace App\Enums;

enum Genero: string
{
    case Masculino = 'M';
    case Feminino = 'F';
    case Outro = 'O';

    /**
     * Obter o rótulo do gênero
     */
    public function label(): string
    {
        return match($this) {
            self::Masculino => 'Masculino',
            self::Feminino => 'Feminino',
            self::Outro => 'Outro',
        };
    }

    /**
     * Obter todos os valores
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Obter todos os rótulos
     */
    public static function labels(): array
    {
        $labels = [];
        foreach (self::cases() as $case) {
            $labels[$case->value] = $case->label();
        }
        return $labels;
    }
}
