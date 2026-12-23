<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cms_facts', function (Blueprint $t) {
            $t->id(); $t->string('key',120)->unique(); $t->string('status',20)->default('draft')->index();
            $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_fact_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('fact_id')->constrained('cms_facts')->cascadeOnDelete(); $t->string('locale',5);
            $t->string('label',240); $t->string('value',240); $t->unique(['fact_id','locale']);
        });
        Schema::create('cms_team_members', function (Blueprint $t) {
            $t->id(); $t->string('slug',120)->unique(); $t->string('group_key',80)->nullable()->index();
            $t->foreignId('photo_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_team_member_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('team_member_id')->constrained('cms_team_members')->cascadeOnDelete(); $t->string('locale',5);
            $t->string('name',240); $t->string('role',240)->nullable(); $t->text('bio')->nullable(); $t->text('message')->nullable();
            $t->unique(['team_member_id','locale']);
        });
        Schema::create('cms_documents', function (Blueprint $t) {
            $t->id(); $t->string('slug',120)->unique(); $t->string('kind',80)->nullable()->index();
            $t->foreignId('file_id')->nullable()->constrained('media_assets')->nullOnDelete(); $t->date('document_updated_at')->nullable();
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_document_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('document_id')->constrained('cms_documents')->cascadeOnDelete(); $t->string('locale',5);
            $t->string('title',240); $t->text('description')->nullable(); $t->unique(['document_id','locale']);
        });
        Schema::create('cms_testimonials', function (Blueprint $t) {
            $t->id(); $t->string('slug',120)->unique(); $t->string('status',20)->default('draft')->index();
            $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_testimonial_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('testimonial_id')->constrained('cms_testimonials')->cascadeOnDelete(); $t->string('locale',5);
            $t->text('quote'); $t->string('name',240)->nullable(); $t->string('role',240)->nullable(); $t->string('company',240)->nullable();
            $t->unique(['testimonial_id','locale']);
        });
        Schema::create('cms_jobs', function (Blueprint $t) {
            $t->id(); $t->string('slug',120)->unique(); $t->date('deadline')->nullable()->index();
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_job_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('job_id')->constrained('cms_jobs')->cascadeOnDelete(); $t->string('locale',5);
            $t->string('title',240); $t->string('location',240)->nullable(); $t->string('employment_type',120)->nullable();
            $t->text('summary')->nullable(); $t->text('description')->nullable(); $t->unique(['job_id','locale']);
        });
        Schema::create('cms_brands', function (Blueprint $t) {
            $t->id(); $t->string('slug',120)->unique(); $t->string('category_key',80)->nullable()->index();
            $t->foreignId('logo_id')->nullable()->constrained('media_assets')->nullOnDelete(); $t->string('website',500)->nullable();
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_brand_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('brand_id')->constrained('cms_brands')->cascadeOnDelete(); $t->string('locale',5);
            $t->string('name',240); $t->text('description')->nullable(); $t->text('relationship')->nullable();
            $t->unique(['brand_id','locale']);
        });
    }

    public function down(): void
    {
        foreach (['cms_brand_translations','cms_brands','cms_job_translations','cms_jobs','cms_testimonial_translations','cms_testimonials','cms_document_translations','cms_documents','cms_team_member_translations','cms_team_members','cms_fact_translations','cms_facts'] as $table) Schema::dropIfExists($table);
    }
};
