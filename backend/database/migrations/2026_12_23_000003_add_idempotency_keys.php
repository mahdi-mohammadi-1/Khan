<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->string('request_key', 64)->nullable()->unique();
        });

        Schema::table('media_assets', function (Blueprint $table): void {
            $table->char('sha256', 64)->nullable()->unique();
        });

        Schema::table('cms_page_section_items', function (Blueprint $table): void {
            $table->string('client_key', 64)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('cms_page_section_items', function (Blueprint $table): void {
            $table->dropUnique(['client_key']);
            $table->dropColumn('client_key');
        });
        Schema::table('media_assets', function (Blueprint $table): void {
            $table->dropUnique(['sha256']);
            $table->dropColumn('sha256');
        });
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropUnique(['request_key']);
            $table->dropColumn('request_key');
        });
    }
};
