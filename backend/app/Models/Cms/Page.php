<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Page extends Model {
    protected $table = 'cms_pages';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(PageTranslation::class); }
    public function heroSlides() { return $this->hasMany(HeroSlide::class)->orderBy('sort_order'); }
}
