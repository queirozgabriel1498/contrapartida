<?php

declare(strict_types=1);

use Contrapartida\Money\Currency;
use Contrapartida\Money\Exception\CurrencyMismatch;
use Contrapartida\Money\Exception\MoneyOverflow;
use Contrapartida\Money\Money;

it('adds, subtracts and negates in cents', function () {
    $a = Money::ofCents(101650);
    $b = Money::ofCents(350);

    expect($a->plus($b)->cents)->toBe(102000)
        ->and($a->minus($b)->cents)->toBe(101300)
        ->and($b->negate()->cents)->toBe(-350)
        ->and(Money::zero()->negate()->cents)->toBe(0);
});

it('multiplies by an integer factor', function () {
    expect(Money::ofCents(-250)->multipliedBy(4)->cents)->toBe(-1000);
});

it('is immutable', function () {
    $a = Money::ofCents(100);
    $a->plus(Money::ofCents(1));

    expect($a->cents)->toBe(100);
});

it('throws instead of turning into a float on overflow', function (Closure $operation) {
    $operation();
})->throws(MoneyOverflow::class)->with([
    'plus' => fn() => Money::ofCents(PHP_INT_MAX)->plus(Money::ofCents(1)),
    'minus' => fn() => Money::ofCents(PHP_INT_MIN)->minus(Money::ofCents(1)),
    'negate' => fn() => Money::ofCents(PHP_INT_MIN)->negate(),
    'multiply' => fn() => Money::ofCents(PHP_INT_MAX)->multipliedBy(2),
]);

it('compares amounts', function () {
    $ten = Money::ofCents(1000);
    $five = Money::ofCents(500);

    expect($ten->greaterThan($five))->toBeTrue()
        ->and($five->lessThan($ten))->toBeTrue()
        ->and($ten->equals(Money::ofCents(1000)))->toBeTrue()
        ->and($ten->compareTo($five))->toBe(1)
        ->and($five->compareTo($ten))->toBe(-1)
        ->and($ten->compareTo(Money::ofCents(1000)))->toBe(0)
        ->and(Money::zero()->isZero())->toBeTrue()
        ->and(Money::ofCents(-1)->isNegative())->toBeTrue()
        ->and(Money::ofCents(1)->isPositive())->toBeTrue()
        ->and(Money::ofCents(-1)->abs()->cents)->toBe(1);
});

it('refuses to combine different currencies', function (Closure $operation) {
    $operation();
})->throws(CurrencyMismatch::class)->with([
    'plus' => fn() => Money::ofCents(100)->plus(Money::ofCents(100, Currency::USD)),
    'minus' => fn() => Money::ofCents(100)->minus(Money::ofCents(100, Currency::USD)),
    'compare' => fn() => Money::ofCents(100)->compareTo(Money::ofCents(100, Currency::USD)),
]);

it('never considers amounts in different currencies equal', function () {
    expect(Money::ofCents(100)->equals(Money::ofCents(100, Currency::USD)))->toBeFalse();
});

it('checks overflow at the exact limits', function () {
    expect(Money::ofCents(PHP_INT_MAX - 1)->plus(Money::ofCents(1))->cents)->toBe(PHP_INT_MAX)
        ->and(Money::ofCents(PHP_INT_MIN + 1)->minus(Money::ofCents(1))->cents)->toBe(PHP_INT_MIN)
        ->and(Money::ofCents(intdiv(PHP_INT_MAX, 2))->multipliedBy(2)->cents)->toBe(PHP_INT_MAX - 1)
        ->and(Money::ofCents(intdiv(PHP_INT_MIN, 2))->multipliedBy(2)->cents)->toBe(PHP_INT_MIN)
        ->and(Money::ofCents(-1)->multipliedBy(-1)->cents)->toBe(1)
        ->and(Money::ofCents(PHP_INT_MAX)->multipliedBy(-1)->cents)->toBe(-PHP_INT_MAX);
});

it('throws on the overflowing side of each multiplication sign case', function (int $a, int $b) {
    Money::ofCents($a)->multipliedBy($b);
})->throws(MoneyOverflow::class)->with([
    'positive x positive' => [intdiv(PHP_INT_MAX, 2) + 1, 2],
    'positive x negative' => [intdiv(PHP_INT_MAX, 2) + 2, -2],
    'negative x positive' => [intdiv(PHP_INT_MIN, 2) - 1, 2],
    'negative x negative' => [PHP_INT_MIN, -1],
]);
