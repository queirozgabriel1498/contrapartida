<?php

declare(strict_types=1);

use Contrapartida\BrDocuments\Cpf;
use Contrapartida\BrDocuments\Exception\InvalidDocument;

it('accepts valid CPFs with or without punctuation', function (string $input) {
    expect(Cpf::isValid($input))->toBeTrue()
        ->and(Cpf::fromString($input)->value)->toBe('52998224725');
})->with(['529.982.247-25', '52998224725']);

it('rejects invalid CPFs', function (string $input) {
    expect(Cpf::isValid($input))->toBeFalse();
})->with([
    'wrong first check digit' => '529.982.247-35',
    'wrong second check digit' => '529.982.247-26',
    'repeated digits' => '111.111.111-11',
    'all zeros' => '000.000.000-00',
    'too short' => '5299822472',
    'too long' => '529982247250',
    'letters' => '52998224A25',
    'spaces are not punctuation' => '529 982 247 25',
    'empty' => '',
]);

it('throws with a clear message when building from an invalid string', function () {
    Cpf::fromString('529.982.247-35');
})->throws(InvalidDocument::class, 'Invalid CPF');

it('formats with the usual mask', function () {
    expect(Cpf::fromString('52998224725')->format())->toBe('529.982.247-25');
});
