<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class NewsCategoryTranslation extends Model {
    protected $table = 'cms_news_category_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function newscategory() { return $this->belongsTo(NewsCategory::class); }
}
