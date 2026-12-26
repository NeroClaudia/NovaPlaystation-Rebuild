<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (DB::getDriverName() !== 'pgsql') {
            throw new RuntimeException(
                'NovaPS membutuhkan PostgreSQL.'
            );
        }

        $schema = DB::selectOne(
            'SELECT current_schema() AS schema_name'
        );

        if ($schema->schema_name !== 'novaps_v2') {
            throw new RuntimeException(
                'Schema aktif harus novaps_v2.'
            );
        }

        $path = database_path('sql/novaps_business.sql');

        if (! File::exists($path)) {
            throw new RuntimeException('File novaps_business.sql tidak ditemukan.');
        }

        $sql = File::get($path);

        // SQL berasal dari file migration tetap dalam repository.
        // @phpstan-ignore argument.type
        DB::unprepared($sql);
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        $schema = DB::selectOne(
            'SELECT current_schema() AS schema_name'
        );

        if ($schema->schema_name !== 'novaps_v2') {
            throw new RuntimeException(
                'Schema aktif harus novaps_v2.'
            );
        }

        DB::unprepared(<<<'SQL'
            DROP VIEW IF EXISTS v_booking_summary;
            DROP VIEW IF EXISTS v_rental_financials;
            DROP VIEW IF EXISTS v_rental;

            DROP VIEW IF EXISTS legacy_rental_extension;
            DROP VIEW IF EXISTS legacy_rental;
            DROP VIEW IF EXISTS legacy_payment;
            DROP VIEW IF EXISTS legacy_booking;
            DROP VIEW IF EXISTS legacy_device;
            DROP VIEW IF EXISTS legacy_users;

            ALTER TABLE IF EXISTS bookings
                DROP CONSTRAINT IF EXISTS booking_requires_delivery;

            DROP TABLE IF EXISTS rental_extensions;
            DROP TABLE IF EXISTS late_fees;
            DROP TABLE IF EXISTS rentals;
            DROP TABLE IF EXISTS refunds;
            DROP TABLE IF EXISTS payments;
            DROP TABLE IF EXISTS deliveries;
            DROP TABLE IF EXISTS bookings;
            DROP TABLE IF EXISTS devices;
            DROP TABLE IF EXISTS device_categories;
            DROP TABLE IF EXISTS user_identities;

            DROP INDEX IF EXISTS uq_users_email_lower;
        SQL);
    }
};
