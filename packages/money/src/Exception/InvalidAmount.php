<?php

declare(strict_types=1);

namespace Contrapartida\Money\Exception;

use InvalidArgumentException;

final class InvalidAmount extends InvalidArgumentException
{
    public static function cannotParse(string $input, string $decimalSeparator): self
    {
        return new self(sprintf(
            'Cannot read "%s" as an amount with "%s" as decimal separator.',
            $input,
            $decimalSeparator,
        ));
    }
}
