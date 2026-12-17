<?php

declare(strict_types=1);

namespace Contrapartida\BrDocuments;

/**
 * Modulo 11 check digit shared by CPF and CNPJ: remainder < 2 gives 0, otherwise 11 - remainder.
 *
 * @internal
 */
final class Mod11
{
    /**
     * @param  list<int>  $values
     * @param  list<int>  $weights  same length as $values
     */
    public static function checkDigit(array $values, array $weights): int
    {
        $sum = 0;
        foreach ($values as $index => $value) {
            $sum += $value * $weights[$index];
        }
        $remainder = $sum % 11;

        return $remainder < 2 ? 0 : 11 - $remainder;
    }
}
