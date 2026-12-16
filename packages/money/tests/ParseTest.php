<?php

declare(strict_types=1);

use Contrapartida\Money\Currency;
use Contrapartida\Money\Exception\InvalidAmount;
use Contrapartida\Money\Exception\MoneyOverflow;
use Contrapartida\Money\Money;

it('parses amounts without floats', function (string $input, string $separator, int $cents) {
    expect(Money::parse($input, decimalSeparator: $separator)->cents)->toBe($cents);
})->with([
    ['1.234,56', ',', 123456],
    ['-0,01', ',', -1],
    ['10,5', ',', 1050],
    ['1234.56', '.', 123456],
    ['+10', '.', 1000],
    ['0', ',', 0],
    ['-0,00', ',', 0],
    ['1234567,89', ',', 123456789],
    ['12.345.678,90', ',', 1234567890],
    ['12,345,678.90', '.', 1234567890],
    ['007,00', ',', 700],
    ['0.1', '.', 10],
]);

it('rejects malformed or ambiguous amounts', function (string $input, string $separator) {
    Money::parse($input, decimalSeparator: $separator);
})->throws(InvalidAmount::class)->with([
    ['1,234', ','],          // three decimals: is it 1.234 or 1234?
    ['1.23,45', ','],        // broken thousands group
    ['', ','],
    ['R$ 10,00', ','],       // currency symbols belong to the caller
    ['10,,0', ','],
    [' 10,00', ','],         // trimming is the caller's job
    [',50', ','],            // integer part is required
    ['10,', ','],            // separator without decimals
    ['1.234', '.'],          // three decimals again, other separator
    ['1,234.5,6', '.'],
    ['--1', ','],
    ['1e3', '.'],
    ['NaN', '.'],
    ['١٢', '.'],             // non-ASCII digits
]);

it('only accepts a dot or a comma as decimal separator', function () {
    Money::parse('10', decimalSeparator: ';');
})->throws(InvalidArgumentException::class);

it('refuses amounts that do not fit in an int', function () {
    Money::parse('92233720368547758,08', decimalSeparator: ',');
})->throws(MoneyOverflow::class);

it('keeps the currency it was given', function () {
    expect(Money::parse('1,00', ',', Currency::BRL)->currency)->toBe(Currency::BRL);
});
