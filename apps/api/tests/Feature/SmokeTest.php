<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;
use function Pest\Laravel\getJson;

it('answers on the root route', function () {
    getJson('/')
        ->assertOk()
        ->assertExactJson(['name' => 'Contrapartida', 'status' => 'ok']);
});

it('answers on the health route', function () {
    get('/up')->assertOk();
});

// The ledger invariants live in PostgreSQL triggers and constraints.
// A suite that silently ran on SQLite would pass without testing them.
it('runs the suite against PostgreSQL with pg_trgm', function () {
    expect(DB::connection()->getDriverName())->toBe('pgsql');
    expect(DB::scalar("select count(*) from pg_extension where extname = 'pg_trgm'"))->toBe(1);
});
