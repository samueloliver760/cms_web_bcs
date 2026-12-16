
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('roles', 'name')) {
            DB::statement(
                'ALTER TABLE roles ADD COLUMN name VARCHAR(255)'
            );
        }

        if (!Schema::hasColumn('roles', 'guard_name')) {
            DB::statement(
                "ALTER TABLE roles ADD COLUMN guard_name VARCHAR(255)"
            );
        }

        DB::statement("
            UPDATE roles
            SET name = role_name
            WHERE name IS NULL
        ");

        DB::statement("
            UPDATE roles
            SET guard_name = 'web'
            WHERE guard_name IS NULL
        ");

        DB::statement("
            ALTER TABLE roles
            ALTER COLUMN name SET NOT NULL
        ");

        DB::statement("
            ALTER TABLE roles
            ALTER COLUMN guard_name SET NOT NULL
        ");

        DB::statement("
            CREATE UNIQUE INDEX IF NOT EXISTS roles_name_guard_unique
            ON roles (name, guard_name)
        ");
    }

    public function down(): void
    {
        // Intentionally preserve the existing roles table.
        // Do not remove its original data or columns.
    }
};
