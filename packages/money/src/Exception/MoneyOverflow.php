<?php

declare(strict_types=1);

namespace Contrapartida\Money\Exception;

use OverflowException;

final class MoneyOverflow extends OverflowException
{
    public static function operation(string $operation): self
    {
        return new self("The result of {$operation} does not fit in a 64-bit integer of cents.");
    }
}
