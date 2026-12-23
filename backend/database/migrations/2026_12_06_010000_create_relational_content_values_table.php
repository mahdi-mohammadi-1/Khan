<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void { Schema::create('content_values',function(Blueprint $t){$t->id();$t->string('workspace',16);$t->text('path');$t->string('value_type',12);$t->text('value')->nullable();$t->timestamps();$t->unique(['workspace','path']);$t->index('workspace');}); }
 public function down():void { Schema::dropIfExists('content_values'); }
};
