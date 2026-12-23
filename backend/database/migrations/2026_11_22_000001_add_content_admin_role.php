<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'is_content_admin')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('is_content_admin')->default(false);
            });
        }
        // The preceding version provisioned admin accounts through this command.
        DB::table('users')->where('name', 'Khan Bostan administrator')->update(['is_content_admin' => true]);
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_content_admin'));
    }
};
