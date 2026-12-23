<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::table('cms_general_settings',function(Blueprint $t){foreach(['linkedin','youtube','x_url']as$c)if(Schema::hasColumn('cms_general_settings',$c))$t->dropColumn($c);});}public function down():void{Schema::table('cms_general_settings',function(Blueprint $t){foreach(['linkedin','youtube','x_url']as$c)if(!Schema::hasColumn('cms_general_settings',$c))$t->string($c,500)->nullable();});}};
