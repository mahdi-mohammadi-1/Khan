<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class HeroSlideTranslation extends Model {
    protected $table = 'cms_hero_slide_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function heroSlide() { return $this->belongsTo(HeroSlide::class, 'hero_slide_id'); }
}
