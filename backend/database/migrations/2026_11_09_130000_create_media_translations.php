<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::create('cms_media_translations',function(Blueprint $t){$t->id();$t->foreignId('media_id')->constrained('media_assets')->cascadeOnDelete();$t->string('locale',5);$t->string('alt_text',300)->nullable();$t->text('caption')->nullable();$t->unique(['media_id','locale']);});}public function down():void{Schema::dropIfExists('cms_media_translations');}};
