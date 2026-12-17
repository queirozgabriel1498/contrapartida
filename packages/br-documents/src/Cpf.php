<?php

declare(strict_types=1);

namespace Contrapartida\BrDocuments;

use Contrapartida\BrDocuments\Exception\InvalidDocument;
use Random\Randomizer;

/**
 * Brazilian individual taxpayer id: 11 digits, the last two are modulo 11 check digits.
 */
final readonly class Cpf
{
    private const array FIRST_WEIGHTS = [10, 9, 8, 7, 6, 5, 4, 3, 2];

    private const array SECOND_WEIGHTS = [11, 10, 9, 8, 7, 6, 5, 4, 3, 2];

    /** @param non-empty-string $value normalized: 11 digits, no punctuation */
    private function __construct(public string $value) {}

    public static function fromString(string $input): self
    {
        $normalized = self::normalize($input);

        return self::hasValidShape($normalized) && self::hasValidCheckDigits($normalized)
            ? new self($normalized)
            : throw InvalidDocument::cpf();
    }

    public static function isValid(string $input): bool
    {
        $normalized = self::normalize($input);

        return self::hasValidShape($normalized) && self::hasValidCheckDigits($normalized);
    }

    /** A random valid CPF, for tests and synthetic data. Same randomizer state, same CPF. */
    public static function generate(Randomizer $random): self
    {
        do {
            $base = $random->getBytesFromString('0123456789', 9);
        } while (count_chars($base, 3) === $base[0]);

        return new self($base . self::checkDigits($base));
    }

    public function format(): string
    {
        return sprintf(
            '%s.%s.%s-%s',
            substr($this->value, 0, 3),
            substr($this->value, 3, 3),
            substr($this->value, 6, 3),
            substr($this->value, 9, 2),
        );
    }

    private static function normalize(string $input): string
    {
        return str_replace(['.', '-', '/'], '', $input);
    }

    /** @phpstan-assert-if-true non-empty-string $value */
    private static function hasValidShape(string $value): bool
    {
        // Eleven equal digits pass the check digit math but are never issued.
        return preg_match('/^\d{11}$/D', $value) === 1 && count_chars($value, 3) !== $value[0];
    }

    private static function hasValidCheckDigits(string $value): bool
    {
        return substr($value, 9) === self::checkDigits(substr($value, 0, 9));
    }

    private static function checkDigits(string $base): string
    {
        $values = array_map(intval(...), str_split($base));
        $first = Mod11::checkDigit($values, self::FIRST_WEIGHTS);
        $values[] = $first;
        $second = Mod11::checkDigit($values, self::SECOND_WEIGHTS);

        return "{$first}{$second}";
    }
}
