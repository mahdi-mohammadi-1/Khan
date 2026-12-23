<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('user_id')->nullable(); $table->string('action', 24);
            $table->unsignedInteger('revision'); $table->longText('document'); $table->timestamp('created_at')->useCurrent();
            $table->index(['revision','created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('content_revisions'); }
};
