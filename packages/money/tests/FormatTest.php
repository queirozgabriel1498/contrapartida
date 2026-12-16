<?php

declare(strict_types=1);

use Contrapartida\Money\Money;

it('formats in the Brazilian style', function (int $cents, string $expected) {
    expect(Money::ofCents($cents)->format())->toBe($expected);
})->with([
    [0, '0,00'],
    [1, '0,01'],
    [-1, '-0,01'],
    [123456, '1.234,56'],
    [-123456789, '-1.234.567,89'],
    [100000000, '1.000.000,00'],
]);

it('writes a machine-readable decimal string', function () {
    expect(Money::ofCents(-123456)->toDecimalString())->toBe('-1234.56')
        ->and(Money::ofCents(5)->toDecimalString())->toBe('0.05');
});

it('formats PHP_INT_MIN without overflowing', function () {
    expect(Money::ofCents(PHP_INT_MIN)->format())->toBe('-92.233.720.368.547.758,08');
});
