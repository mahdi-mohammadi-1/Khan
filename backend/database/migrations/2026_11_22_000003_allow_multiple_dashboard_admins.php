<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS users_single_content_admin');
            return;
        }

        if ($driver === 'mysql') {
            $exists = DB::selectOne(
                'SELECT COUNT(*) AS aggregate FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
                ['users', 'users_single_content_admin'],
            );

            if ((int) ($exists->aggregate ?? 0) > 0) {
                DB::statement('ALTER TABLE users DROP INDEX users_single_content_admin');
            }
        }
    }

    public function down(): void
    {
        // A partial unique index is unsupported by MySQL and no longer required.
    }
};
