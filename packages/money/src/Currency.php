<?php

declare(strict_types=1);

namespace Contrapartida\Money;

enum Currency: string
{
    case BRL = 'BRL';
    case USD = 'USD';

    /** Number of minor units in one major unit, as a power of ten. */
    public function decimals(): int
    {
        return match ($this) {
            self::BRL, self::USD => 2,
        };
    }
}
