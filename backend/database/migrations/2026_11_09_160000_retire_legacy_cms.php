<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach ([
            'content_values','site_settings_relational','site_brands','site_faq','site_gallery','site_jobs',
            'site_testimonials','site_documents','site_team','site_facts','site_news','site_categories',
            'site_projects','site_partners','site_products_images','site_products','site_slides','site_sliders',
            'site_navigation_items','site_page_sections','site_pages','content_items','pages','content_revisions',
            'site_resources','site_content'
        ] as $table) Schema::dropIfExists($table);
    }
    public function down(): void
    {
        throw new RuntimeException('Legacy CMS restoration requires the pre-retirement SQLite backup.');
    }
};
