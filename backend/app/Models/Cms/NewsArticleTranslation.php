<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class NewsArticleTranslation extends Model {
    protected $table = 'cms_news_article_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function newsarticle() { return $this->belongsTo(NewsArticle::class); }
}
