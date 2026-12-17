<?php

declare(strict_types=1);

use Contrapartida\BrDocuments\Cnpj;
use Contrapartida\BrDocuments\Cpf;
use Contrapartida\BrDocuments\Tests\Support\Seed;

it('generates valid documents that survive formatting and normalizing', function () {
    $seed = Seed::value();
    $random = Seed::randomizer($seed);

    for ($i = 0; $i < 5_000; $i++) {
        $cpf = Cpf::generate($random);
        $numeric = Cnpj::generate($random, alphanumeric: false);
        $alphanumeric = Cnpj::generate($random, alphanumeric: true);

        expect(Cpf::fromString($cpf->format())->value)->toBe($cpf->value, "seed={$seed}")
            ->and(Cnpj::fromString($numeric->format())->value)->toBe($numeric->value, "seed={$seed}")
            ->and($numeric->isAlphanumeric())->toBeFalse("seed={$seed}")
            ->and(Cnpj::fromString($alphanumeric->format())->value)->toBe($alphanumeric->value, "seed={$seed}");
    }
});

it('breaks validation when any single check digit changes', function () {
    $seed = Seed::value();
    $random = Seed::randomizer($seed);

    for ($i = 0; $i < 2_000; $i++) {
        foreach ([Cpf::generate($random)->value, Cnpj::generate($random, alphanumeric: true)->value] as $document) {
            $position = strlen($document) - $random->getInt(1, 2);
            $digit = (int) $document[$position];
            $changed = substr_replace($document, (string) (($digit + $random->getInt(1, 9)) % 10), $position, 1);

            $valid = strlen($document) === 11 ? Cpf::isValid($changed) : Cnpj::isValid($changed);
            expect($valid)->toBeFalse("seed={$seed} original={$document} changed={$changed}");
        }
    }
});

it('generates the same documents from the same seed', function () {
    $a = Seed::randomizer(42);
    $b = Seed::randomizer(42);

    expect(Cpf::generate($a)->value)->toBe(Cpf::generate($b)->value)
        ->and(Cnpj::generate($a, true)->value)->toBe(Cnpj::generate($b, true)->value);
});
