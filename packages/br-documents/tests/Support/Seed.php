<?php

declare(strict_types=1);

namespace Contrapartida\BrDocuments\Tests\Support;

use Random\Engine\Xoshiro256StarStar;
use Random\Randomizer;

/**
 * Seeded randomness for property tests.
 *
 * Every run prints nothing on success. On failure the assertion message carries the
 * seed, and CONTRAPARTIDA_SEED=<seed> replays the exact same inputs.
 */
final class Seed
{
    public static function value(): int
    {
        $fromEnv = getenv('CONTRAPARTIDA_SEED');

        return is_string($fromEnv) && preg_match('/^\d+$/', $fromEnv) === 1
            ? (int) $fromEnv
            : random_int(1, PHP_INT_MAX);
    }

    public static function randomizer(int $seed): Randomizer
    {
        return new Randomizer(new Xoshiro256StarStar($seed));
    }
}
