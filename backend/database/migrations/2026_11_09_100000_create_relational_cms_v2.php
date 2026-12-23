<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cms_pages', function (Blueprint $t) {
            $t->id(); $t->string('key', 50)->unique(); $t->string('slug', 120)->unique();
            $t->string('status', 20)->default('published')->index(); $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('cms_page_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('page_id')->constrained('cms_pages')->cascadeOnDelete();
            $t->string('locale', 5); $t->string('title', 240); $t->text('intro')->nullable();
            $t->string('seo_title', 240)->nullable(); $t->text('seo_description')->nullable();
            $t->unique(['page_id','locale']);
        });
        Schema::create('cms_product_categories', function (Blueprint $t) {
            $t->id(); $t->foreignId('parent_id')->nullable()->constrained('cms_product_categories')->restrictOnDelete();
            $t->string('slug',120)->unique(); $t->foreignId('image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $t->string('status',20)->default('published')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_product_category_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained('cms_product_categories')->cascadeOnDelete();
            $t->string('locale',5); $t->string('name',240); $t->text('description')->nullable(); $t->unique(['category_id','locale']);
        });
        Schema::create('cms_products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained('cms_product_categories')->restrictOnDelete();
            $t->string('slug',120)->unique(); $t->string('placement',50)->index();
            $t->foreignId('main_image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $t->boolean('is_featured')->default(false); $t->string('status',20)->default('draft')->index();
            $t->unsignedInteger('sort_order')->default(0); $t->timestamp('published_at')->nullable()->index(); $t->timestamps();
            $t->index(['category_id','status','sort_order']);
        });
        Schema::create('cms_product_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained('cms_products')->cascadeOnDelete(); $t->string('locale',5);
            $t->string('name',240); $t->text('summary')->nullable(); $t->text('description')->nullable();
            $t->string('origin',240)->nullable(); $t->string('packaging',240)->nullable();
            $t->string('seo_title',240)->nullable(); $t->text('seo_description')->nullable(); $t->unique(['product_id','locale']);
        });
        Schema::create('cms_product_images', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained('cms_products')->cascadeOnDelete();
            $t->foreignId('media_id')->constrained('media_assets')->restrictOnDelete(); $t->unsignedInteger('sort_order')->default(0);
            $t->unique(['product_id','media_id']);
        });
        $this->createEditorial('news_categories','news_category','news_articles','news_article');
        $this->createEditorial('project_types','project_type','projects','project');
        foreach (['services'=>'service','activities'=>'activity','partners'=>'partner','target_markets'=>'target_market','gallery_items'=>'gallery_item','faqs'=>'faq'] as $name=>$singular) $this->createCollection($name,$singular);
        Schema::create('cms_hero_slides', function (Blueprint $t) {
            $t->id(); $t->foreignId('page_id')->constrained('cms_pages')->cascadeOnDelete();
            $t->foreignId('desktop_image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $t->foreignId('mobile_image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0);
            $t->timestamp('starts_at')->nullable(); $t->timestamp('ends_at')->nullable(); $t->timestamps();
        });
        Schema::create('cms_hero_slide_translations', function (Blueprint $t) {
            $t->id(); $t->foreignId('hero_slide_id')->constrained('cms_hero_slides')->cascadeOnDelete();
            $t->string('locale',5); $t->string('eyebrow',160)->nullable(); $t->string('title',240); $t->text('description')->nullable();
            $t->unique(['hero_slide_id','locale']);
        });
    }

    private function createCollection(string $name, string $singular): void
    {
        Schema::create('cms_'.$name, function (Blueprint $t) use ($name) {
            $t->id(); $t->string('slug',120)->nullable()->unique();
            $t->foreignId('image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('cms_'.$singular.'_translations', function (Blueprint $t) use ($name,$singular) { $t->id(); $t->foreignId($singular.'_id')->constrained('cms_'.$name)->cascadeOnDelete();
            $t->string('locale',5); $t->string('title',240); $t->text('summary')->nullable(); $t->text('description')->nullable();
            $t->unique([$singular.'_id','locale']);
        });
    }

    private function createEditorial(string $categories, string $categorySingular, string $entries, string $singular): void
    {
        Schema::create('cms_'.$categories, function (Blueprint $t) { $t->id(); $t->string('slug',120)->unique(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps(); });
        Schema::create('cms_'.$categorySingular.'_translations', function (Blueprint $t) use ($categories,$categorySingular) {
            $key=$categorySingular.'_id'; $t->id(); $t->foreignId($key)->constrained('cms_'.$categories)->cascadeOnDelete(); $t->string('locale',5); $t->string('name',240); $t->unique([$key,'locale']);
        });
        Schema::create('cms_'.$entries, function (Blueprint $t) use ($categories) {
            $t->id(); $t->foreignId('category_id')->constrained('cms_'.$categories)->restrictOnDelete(); $t->string('slug',120)->unique();
            $t->foreignId('image_id')->nullable()->constrained('media_assets')->nullOnDelete(); $t->boolean('is_featured')->default(false);
            $t->string('status',20)->default('draft')->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamp('published_at')->nullable()->index(); $t->timestamps();
        });
        Schema::create('cms_'.$singular.'_translations', function (Blueprint $t) use ($entries,$singular) {
            $key=$singular.'_id'; $t->id(); $t->foreignId($key)->constrained('cms_'.$entries)->cascadeOnDelete(); $t->string('locale',5);
            $t->string('title',240); $t->text('summary')->nullable(); $t->text('body')->nullable(); $t->string('seo_title',240)->nullable(); $t->text('seo_description')->nullable(); $t->unique([$key,'locale']);
        });
    }

    public function down(): void
    {
        foreach (['cms_hero_slide_translations','cms_hero_slides','cms_faq_translations','cms_faqs','cms_gallery_item_translations','cms_gallery_items','cms_target_market_translations','cms_target_markets','cms_partner_translations','cms_partners','cms_activity_translations','cms_activities','cms_service_translations','cms_services','cms_project_translations','cms_projects','cms_project_type_translations','cms_project_types','cms_news_article_translations','cms_news_articles','cms_news_category_translations','cms_news_categories','cms_product_images','cms_product_translations','cms_products','cms_product_category_translations','cms_product_categories','cms_page_translations','cms_pages'] as $table) Schema::dropIfExists($table);
    }
};
