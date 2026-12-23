<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class NewsCategory extends Model {
    protected $table = 'cms_news_categories';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(NewsCategoryTranslation::class); }
    public function articles() { return $this->hasMany(NewsArticle::class, 'category_id'); }
}
