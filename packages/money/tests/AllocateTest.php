<?php

declare(strict_types=1);

use Contrapartida\Money\Money;

/**
 * @param  list<Money>  $parts
 * @return list<int>
 */
function centsOf(array $parts): array
{
    return array_map(fn(Money $m): int => $m->cents, $parts);
}

it('allocates without losing cents', function () {
    expect(centsOf(Money::ofCents(10000)->allocate([1, 1, 1])))->toBe([3334, 3333, 3333]);
});

it('allocates negative amounts symmetrically', function () {
    expect(centsOf(Money::ofCents(-10000)->allocate([1, 1, 1])))->toBe([-3334, -3333, -3333]);
});

it('follows uneven ratios and gives leftover cents to the first parts', function () {
    expect(centsOf(Money::ofCents(100)->allocate([70, 30])))->toBe([70, 30])
        ->and(centsOf(Money::ofCents(5)->allocate([3, 7])))->toBe([2, 3])
        ->and(centsOf(Money::ofCents(1)->allocate([1, 1, 1])))->toBe([1, 0, 0]);
});

it('never gives anything to a zero ratio', function () {
    expect(centsOf(Money::ofCents(101)->allocate([0, 1, 1])))->toBe([0, 51, 50]);
});

/** @param list<int> $ratios */
it('rejects ratios that cannot be used', function () {
    $cases = ['empty' => [], 'all zero' => [0, 0], 'negative' => [1, -1]];

    foreach ($cases as $case => $ratios) {
        expect(fn() => Money::ofCents(100)->allocate($ratios))
            ->toThrow(InvalidArgumentException::class, null, $case);
    }
});
