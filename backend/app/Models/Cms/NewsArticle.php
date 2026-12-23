<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class NewsArticle extends Model {
    protected $table = 'cms_news_articles';
    protected $guarded = ['id'];
    protected function casts(): array { return ['is_featured'=>'boolean','published_at'=>'datetime','starts_at'=>'datetime','ends_at'=>'datetime']; }
    public function category() { return $this->belongsTo(NewsCategory::class, 'category_id'); }
    public function translations() { return $this->hasMany(NewsArticleTranslation::class); }
}
