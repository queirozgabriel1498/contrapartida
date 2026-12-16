<?php

declare(strict_types=1);

use Contrapartida\Money\Money;
use Contrapartida\Money\Tests\Support\Seed;

it('always adds allocated parts back to the original amount', function () {
    $seed = Seed::value();
    $random = Seed::randomizer($seed);

    for ($i = 0; $i < 10_000; $i++) {
        $amount = Money::ofCents($random->getInt(-10_000_000_000, 10_000_000_000));
        $ratios = array_map(
            fn(): int => $random->getInt(0, 1_000),
            range(1, $random->getInt(1, 12)),
        );
        if (array_sum($ratios) === 0) {
            $ratios[0] = 1;
        }

        $sum = array_sum(array_map(fn(Money $m): int => $m->cents, $amount->allocate($ratios)));

        expect($sum)->toBe($amount->cents, "seed={$seed} amount={$amount->cents} ratios=" . implode(',', $ratios));
    }
});

it('reads back what it formats', function () {
    $seed = Seed::value();
    $random = Seed::randomizer($seed);

    for ($i = 0; $i < 100_000; $i++) {
        $cents = $random->getInt(PHP_INT_MIN, PHP_INT_MAX);
        $money = Money::ofCents($cents);

        expect(Money::parse($money->format(), decimalSeparator: ',')->cents)
            ->toBe($cents, "seed={$seed} cents={$cents}");
        expect(Money::parse($money->toDecimalString(), decimalSeparator: '.')->cents)
            ->toBe($cents, "seed={$seed} cents={$cents}");
    }
});
