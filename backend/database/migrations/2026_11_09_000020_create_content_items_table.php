<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::create('content_items',function(Blueprint $t){$t->id();$t->string('module',40)->index();$t->json('title');$t->json('summary')->nullable();$t->string('image')->nullable();$t->string('status',20)->default('draft');$t->unsignedInteger('sort_order')->default(0);$t->timestamps();});}public function down():void{Schema::dropIfExists('content_items');}};
