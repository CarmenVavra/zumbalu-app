<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientPointsException extends RuntimeException
{
    public function __construct(public readonly int $balance, public readonly int $cost)
    {
        parent::__construct('Noch nicht genug Punkte für diese Belohnung.');
    }

    public function missing(): int
    {
        return max(0, $this->cost - $this->balance);
    }
}
