<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(!Schema::hasColumn('users','is_content_admin'))Schema::table('users',fn(Blueprint $t)=>$t->boolean('is_content_admin')->default(false));
  if(!Schema::hasColumn('users','content_role'))Schema::table('users',fn(Blueprint $t)=>$t->string('content_role',20)->default('viewer')->index());
  DB::table('users')->where('is_content_admin',true)->update(['content_role'=>'admin']);
 }
 public function down():void{Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('content_role'));}
};
