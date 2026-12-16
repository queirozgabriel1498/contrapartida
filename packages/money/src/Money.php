<?php

declare(strict_types=1);

namespace Contrapartida\Money;

use Contrapartida\Money\Exception\CurrencyMismatch;
use Contrapartida\Money\Exception\InvalidAmount;
use Contrapartida\Money\Exception\MoneyOverflow;
use InvalidArgumentException;

/**
 * An amount of money as an integer number of cents. Never a float.
 */
final readonly class Money
{
    private const string INT_MAX_DIGITS = '9223372036854775807';

    private const string INT_MIN_DIGITS = '9223372036854775808';

    private function __construct(
        public int $cents,
        public Currency $currency,
    ) {}

    public static function ofCents(int $cents, Currency $currency = Currency::BRL): self
    {
        return new self($cents, $currency);
    }

    public static function zero(Currency $currency = Currency::BRL): self
    {
        return new self(0, $currency);
    }

    /**
     * Reads an amount written by a person or a bank file.
     *
     * The caller must say which character is the decimal separator. Guessing is how
     * "1.234" becomes R$ 1,23 in one file and R$ 1.234,00 in another. The other
     * character may appear only as a thousands separator in groups of three.
     * Anything else (spaces, currency symbols, more decimals than the currency has)
     * is rejected instead of rounded or trimmed.
     */
    public static function parse(string $input, string $decimalSeparator, Currency $currency = Currency::BRL): self
    {
        if ($decimalSeparator !== ',' && $decimalSeparator !== '.') {
            throw new InvalidArgumentException('The decimal separator must be "," or ".".');
        }

        $groupSeparator = $decimalSeparator === ',' ? '.' : ',';
        $decimals = $currency->decimals();
        $pattern = sprintf(
            '/^([+-]?)(\d{1,3}(?:%2$s\d{3})+|\d+)(?:%1$s(\d{1,%3$d}))?$/D',
            preg_quote($decimalSeparator, '/'),
            preg_quote($groupSeparator, '/'),
            $decimals,
        );

        if (preg_match($pattern, $input, $match) !== 1) {
            throw InvalidAmount::cannotParse($input, $decimalSeparator);
        }

        $negative = $match[1] === '-';
        $integerPart = str_replace($groupSeparator, '', $match[2]);
        $fractionPart = str_pad($match[3] ?? '', $decimals, '0');
        $digits = ltrim($integerPart . $fractionPart, '0');

        return new self(self::digitsToInt($digits === '' ? '0' : $digits, $negative), $currency);
    }

    public function plus(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(CheckedMath::add($this->cents, $other->cents), $this->currency);
    }

    public function minus(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(CheckedMath::subtract($this->cents, $other->cents), $this->currency);
    }

    public function negate(): self
    {
        return new self(CheckedMath::negate($this->cents), $this->currency);
    }

    public function abs(): self
    {
        return $this->cents < 0 ? $this->negate() : $this;
    }

    public function multipliedBy(int $factor): self
    {
        return new self(CheckedMath::multiply($this->cents, $factor), $this->currency);
    }

    /**
     * Splits the amount by integer ratios without losing a cent.
     *
     * Each part gets its share rounded toward zero. The cents left over go, one at a
     * time, to the first parts with a non-zero ratio, so R$ 100,00 split three ways
     * is always 33,34 + 33,33 + 33,33 and the parts always add back to the total.
     *
     * @param  list<int>  $ratios
     * @return list<self>
     */
    public function allocate(array $ratios): array
    {
        if ($ratios === []) {
            throw new InvalidArgumentException('At least one ratio is required.');
        }

        $total = 0;
        foreach ($ratios as $ratio) {
            if ($ratio < 0) {
                throw new InvalidArgumentException('Ratios cannot be negative.');
            }
            $total = CheckedMath::add($total, $ratio);
        }

        if ($total === 0) {
            throw new InvalidArgumentException('At least one ratio must be greater than zero.');
        }

        // cents * ratio / total, computed without multiplying the full amount first.
        $quotient = intdiv($this->cents, $total);
        $remainder = $this->cents % $total;

        $shares = [];
        $allocated = 0;
        foreach ($ratios as $ratio) {
            $share = CheckedMath::add(
                CheckedMath::multiply($quotient, $ratio),
                intdiv(CheckedMath::multiply($remainder, $ratio), $total),
            );
            $shares[] = $share;
            $allocated = CheckedMath::add($allocated, $share);
        }

        $leftover = CheckedMath::subtract($this->cents, $allocated);
        $step = $leftover <=> 0;
        foreach ($ratios as $index => $ratio) {
            if ($leftover === 0) {
                break;
            }
            if ($ratio > 0) {
                $shares[$index] += $step;
                $leftover -= $step;
            }
        }

        return array_values(array_map(fn(int $cents): self => new self($cents, $this->currency), $shares));
    }

    public function compareTo(self $other): int
    {
        $this->assertSameCurrency($other);

        return $this->cents <=> $other->cents;
    }

    public function equals(self $other): bool
    {
        return $this->currency === $other->currency && $this->cents === $other->cents;
    }

    public function greaterThan(self $other): bool
    {
        return $this->compareTo($other) > 0;
    }

    public function lessThan(self $other): bool
    {
        return $this->compareTo($other) < 0;
    }

    public function isZero(): bool
    {
        return $this->cents === 0;
    }

    public function isPositive(): bool
    {
        return $this->cents > 0;
    }

    public function isNegative(): bool
    {
        return $this->cents < 0;
    }

    /** Brazilian display format: "-1.234,56". Parse it back with decimalSeparator ",". */
    public function format(): string
    {
        [$sign, $integer, $fraction] = $this->split();
        $grouped = strrev(implode('.', str_split(strrev($integer), 3)));

        return "{$sign}{$grouped},{$fraction}";
    }

    /** Machine format: "-1234.56". Parse it back with decimalSeparator ".". */
    public function toDecimalString(): string
    {
        [$sign, $integer, $fraction] = $this->split();

        return "{$sign}{$integer}.{$fraction}";
    }

    /**
     * Works on the decimal string, so PHP_INT_MIN needs no special case.
     *
     * @return array{string, string, string}
     */
    private function split(): array
    {
        $decimals = $this->currency->decimals();
        $digits = str_pad(ltrim((string) $this->cents, '-'), $decimals + 1, '0', STR_PAD_LEFT);

        return [
            $this->cents < 0 ? '-' : '',
            substr($digits, 0, -$decimals),
            substr($digits, -$decimals),
        ];
    }

    private static function digitsToInt(string $digits, bool $negative): int
    {
        $limit = $negative ? self::INT_MIN_DIGITS : self::INT_MAX_DIGITS;

        if (strlen($digits) > strlen($limit)
            || (strlen($digits) === strlen($limit) && strcmp($digits, $limit) > 0)) {
            throw MoneyOverflow::operation('parsing');
        }

        if ($negative && $digits === self::INT_MIN_DIGITS) {
            return PHP_INT_MIN;
        }

        $value = (int) $digits;

        return $negative ? -$value : $value;
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw CurrencyMismatch::between($this->currency, $other->currency);
        }
    }
}
