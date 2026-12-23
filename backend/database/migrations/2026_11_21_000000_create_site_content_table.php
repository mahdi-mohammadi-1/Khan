<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_content', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->unsignedInteger('revision')->default(0);
            $table->json('draft');
            $table->json('published');
            $table->timestamp('published_at')->nullable();
        });

        $empty = '{"version":1,"profile":{},"records":{}}';
        DB::table('site_content')->insert(['id' => 1, 'draft' => $empty, 'published' => $empty]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_content');
    }
};
