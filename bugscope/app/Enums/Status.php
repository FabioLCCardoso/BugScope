<?php

namespace App\Enums;

enum Status: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Resolved = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Aberto',
            self::InProgress => 'Em andamento',
            self::Review => 'Em revisão',
            self::Resolved => 'Resolvido',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Open => 'blue',
            self::InProgress => 'amber',
            self::Review => 'violet',
            self::Resolved => 'green',
        };
    }
}
