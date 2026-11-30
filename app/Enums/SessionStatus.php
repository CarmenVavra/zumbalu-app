<?php

namespace App\Enums;

enum SessionStatus: string
{
    case Running = 'running';
    case Paused = 'paused';
    case Finished = 'finished';

    public function isOpen(): bool
    {
        return $this !== self::Finished;
    }
}
