<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::create('cms_project_images',function(Blueprint $t){$t->id();$t->foreignId('project_id')->constrained('cms_projects')->cascadeOnDelete();$t->foreignId('media_id')->constrained('media_assets')->restrictOnDelete();$t->unsignedInteger('sort_order')->default(0);$t->unique(['project_id','media_id']);});}public function down():void{Schema::dropIfExists('cms_project_images');}};
