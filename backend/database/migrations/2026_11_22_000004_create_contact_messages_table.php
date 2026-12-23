<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up(): void {Schema::create('contact_messages',function(Blueprint $table){$table->id();$table->string('name',120);$table->string('phone',60)->nullable();$table->string('email',190)->nullable();$table->string('subject',190)->nullable();$table->text('message');$table->string('locale',10)->default('fa');$table->string('status',20)->default('new')->index();$table->string('ip_hash',64)->nullable();$table->text('user_agent')->nullable();$table->timestamp('read_at')->nullable();$table->timestamps();});}public function down(): void {Schema::dropIfExists('contact_messages');}};
