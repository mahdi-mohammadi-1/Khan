<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // MySQL does not support partial indexes. The dashboard now supports
        // multiple administrators, so no database-level single-admin index is needed.
    }

    public function down(): void
    {
        // Kept as a no-op for cross-database rollback compatibility.
    }
};
