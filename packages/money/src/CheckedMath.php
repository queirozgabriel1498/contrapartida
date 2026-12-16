<?php

declare(strict_types=1);

namespace Contrapartida\Money;

use Contrapartida\Money\Exception\MoneyOverflow;

/**
 * Integer arithmetic that refuses to overflow.
 *
 * In PHP an int that overflows silently becomes a float. For money that is a bug
 * nobody sees until the totals stop matching, so every operation checks its bounds
 * before running and throws instead of producing a float.
 *
 * @internal
 */
final class CheckedMath
{
    public static function add(int $a, int $b): int
    {
        if (($b > 0 && $a > PHP_INT_MAX - $b) || ($b < 0 && $a < PHP_INT_MIN - $b)) {
            throw MoneyOverflow::operation('an addition');
        }

        return $a + $b;
    }

    public static function subtract(int $a, int $b): int
    {
        if (($b < 0 && $a > PHP_INT_MAX + $b) || ($b > 0 && $a < PHP_INT_MIN + $b)) {
            throw MoneyOverflow::operation('a subtraction');
        }

        return $a - $b;
    }

    public static function multiply(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }

        if ($a > 0) {
            $overflows = $b > 0 ? $a > intdiv(PHP_INT_MAX, $b) : $b < intdiv(PHP_INT_MIN, $a);
        } else {
            $overflows = $b > 0 ? $a < intdiv(PHP_INT_MIN, $b) : $a < intdiv(PHP_INT_MAX, $b);
        }

        if ($overflows) {
            throw MoneyOverflow::operation('a multiplication');
        }

        return $a * $b;
    }

    public static function negate(int $a): int
    {
        return $a === PHP_INT_MIN ? throw MoneyOverflow::operation('a negation') : -$a;
    }
}
