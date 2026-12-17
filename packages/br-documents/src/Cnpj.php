<?php

declare(strict_types=1);

namespace Contrapartida\BrDocuments;

use Contrapartida\BrDocuments\Exception\InvalidDocument;
use Random\Randomizer;

/**
 * Brazilian company id. Since July 2026 (IN RFB 2.229/2024) the first 12 characters
 * may be letters or digits; the last 2 are still numeric check digits.
 *
 * Each character counts as its ASCII code minus 48, so digits keep their value and
 * "A" is 17. The weights and the modulo 11 rule are the same as before, which is why
 * numeric CNPJs issued earlier stay valid.
 */
final readonly class Cnpj
{
    private const array FIRST_WEIGHTS = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    private const array SECOND_WEIGHTS = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    private const string DIGITS = '0123456789';

    private const string ALPHANUMERIC = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    /** @param non-empty-string $value normalized: uppercase, no punctuation */
    private function __construct(public string $value) {}

    public static function fromString(string $input): self
    {
        $normalized = self::normalize($input);

        return self::hasValidShape($normalized) && self::hasValidCheckDigits($normalized)
            ? new self($normalized)
            : throw InvalidDocument::cnpj();
    }

    public static function isValid(string $input): bool
    {
        $normalized = self::normalize($input);

        return self::hasValidShape($normalized) && self::hasValidCheckDigits($normalized);
    }

    /** A random valid CNPJ, for tests and synthetic data. Same randomizer state, same CNPJ. */
    public static function generate(Randomizer $random, bool $alphanumeric = true): self
    {
        do {
            $base = $random->getBytesFromString($alphanumeric ? self::ALPHANUMERIC : self::DIGITS, 12);
        } while (count_chars($base, 3) === $base[0]);

        return new self($base . self::checkDigits($base));
    }

    public function isAlphanumeric(): bool
    {
        return preg_match('/[A-Z]/', $this->value) === 1;
    }

    public function format(): string
    {
        return sprintf(
            '%s.%s.%s/%s-%s',
            substr($this->value, 0, 2),
            substr($this->value, 2, 3),
            substr($this->value, 5, 3),
            substr($this->value, 8, 4),
            substr($this->value, 12, 2),
        );
    }

    private static function normalize(string $input): string
    {
        // strtoupper is ASCII-only in PHP 8, so "á" stays as it is and fails the shape check.
        return strtoupper(str_replace(['.', '-', '/'], '', $input));
    }

    /** @phpstan-assert-if-true non-empty-string $value */
    private static function hasValidShape(string $value): bool
    {
        return preg_match('/^[0-9A-Z]{12}\d{2}$/D', $value) === 1 && count_chars($value, 3) !== $value[0];
    }

    private static function hasValidCheckDigits(string $value): bool
    {
        return substr($value, 12) === self::checkDigits(substr($value, 0, 12));
    }

    private static function checkDigits(string $base): string
    {
        $values = array_map(static fn(string $char): int => ord($char) - 48, str_split($base));
        $first = Mod11::checkDigit($values, self::FIRST_WEIGHTS);
        $values[] = $first;
        $second = Mod11::checkDigit($values, self::SECOND_WEIGHTS);

        return "{$first}{$second}";
    }
}
