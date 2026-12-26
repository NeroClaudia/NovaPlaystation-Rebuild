<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer');
            $table->string('phone', 20)->nullable()->unique();
            $table->string('username', 50)->nullable()->unique();
            $table->string('address', 255)->nullable();
            $table->string('recovery_pin_hash', 255)->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
                ALTER TABLE users
                ADD COLUMN user_id BIGINT
                    GENERATED ALWAYS AS (id) STORED,
                ADD COLUMN full_name VARCHAR(255)
                    GENERATED ALWAYS AS (name) STORED,
                ADD COLUMN password_hash VARCHAR(255)
                    GENERATED ALWAYS AS (password) STORED
            SQL);

            DB::statement(<<<'SQL'
                ALTER TABLE users
                ADD CONSTRAINT chk_users_role
                CHECK (role IN ('customer', 'admin'))
            SQL);

            DB::statement(<<<'SQL'
                ALTER TABLE users
                ADD CONSTRAINT chk_users_staff_username
                CHECK (role = 'customer' OR username IS NOT NULL)
            SQL);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
                ALTER TABLE users
                DROP CONSTRAINT IF EXISTS chk_users_role,
                DROP CONSTRAINT IF EXISTS chk_users_staff_username,
                DROP COLUMN IF EXISTS user_id,
                DROP COLUMN IF EXISTS full_name,
                DROP COLUMN IF EXISTS password_hash
            SQL);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->dropUnique(['username']);

            $table->dropColumn([
                'role',
                'phone',
                'username',
                'address',
                'recovery_pin_hash',
            ]);
        });
    }
};
