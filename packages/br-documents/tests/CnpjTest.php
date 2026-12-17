<?php

declare(strict_types=1);

use Contrapartida\BrDocuments\Cnpj;
use Contrapartida\BrDocuments\Exception\InvalidDocument;

it('validates the alphanumeric CNPJ from the Receita Federal manual', function () {
    // Manual de cálculo do DV do CNPJ: sums 459 and 424 give check digits 3 and 5.
    expect(Cnpj::isValid('12.ABC.345/01DE-35'))->toBeTrue()
        ->and(Cnpj::isValid('12ABC34501DE36'))->toBeFalse()
        ->and(Cnpj::fromString('12.abc.345/01de-35')->value)->toBe('12ABC34501DE35');
});

it('still validates numeric CNPJs', function () {
    expect(Cnpj::isValid('11.222.333/0001-81'))->toBeTrue()
        ->and(Cnpj::isValid('11.222.333/0001-82'))->toBeFalse();
});

it('rejects malformed CNPJs', function (string $input) {
    expect(Cnpj::isValid($input))->toBeFalse();
})->with([
    'letters in the check digits' => '12ABC34501DEA5',
    'repeated characters' => '00000000000000',
    'too short' => '12ABC34501DE3',
    'too long' => '12ABC34501DE355',
    'symbols' => '12ABC345#1DE35',
    'non-ASCII letter' => '12ÁBC34501DE35',
    'empty' => '',
]);

it('throws with a clear message when building from an invalid string', function () {
    Cnpj::fromString('12ABC34501DE36');
})->throws(InvalidDocument::class, 'Invalid CNPJ');

it('formats with the usual mask', function () {
    expect(Cnpj::fromString('12ABC34501DE35')->format())->toBe('12.ABC.345/01DE-35')
        ->and(Cnpj::fromString('11222333000181')->format())->toBe('11.222.333/0001-81');
});

it('tells numeric and alphanumeric CNPJs apart', function () {
    expect(Cnpj::fromString('11222333000181')->isAlphanumeric())->toBeFalse()
        ->and(Cnpj::fromString('12ABC34501DE35')->isAlphanumeric())->toBeTrue();
});
