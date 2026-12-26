<?php

namespace Tests\Postgres;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

abstract class PostgresTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! app()->environment('testing')) {
            throw new RuntimeException('Integration tests require testing environment');
        }

        if (DB::getDriverName() !== 'pgsql') {
            throw new RuntimeException('PostgreSQL connection is required');
        }

        $connection = DB::connection();

        if ($connection->getConfig('host') !== '127.0.0.1' || $connection->getDatabaseName() !== 'novaps_testing' || (int) $connection->getConfig('port') !== 5433) {
            throw new RuntimeException('Unsafe Database connection for integration testing');
        }

        $database = DB::selectOne(
            'SELECT current_database() AS db,
                    current_schema() AS schema_name'
        );

        if ($database->db !== 'novaps_testing' || $database->schema_name !== 'novaps_v2') {
            throw new RuntimeException('Unexpected PostgreSQL database or schema');
        }

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        try {
            if ($this->app !== null && DB::transactionLevel() > 0) {
                DB::rollBack(0);
            }

        } finally {
            parent::tearDown();
        }
    }
}
