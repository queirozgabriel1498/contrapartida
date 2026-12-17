<?php

declare(strict_types=1);

namespace Contrapartida\BrDocuments\Exception;

use InvalidArgumentException;

/**
 * The message never contains the document itself: exception messages end up in
 * logs, and a CPF is personal data.
 */
final class InvalidDocument extends InvalidArgumentException
{
    public static function cpf(): self
    {
        return new self('Invalid CPF: expected 11 digits with valid check digits.');
    }

    public static function cnpj(): self
    {
        return new self('Invalid CNPJ: expected 12 characters [0-9A-Z] and 2 valid check digits.');
    }
}
