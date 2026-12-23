<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class HeroSlide extends Model {
    protected $table = 'cms_hero_slides';
    protected $guarded = ['id'];
    protected function casts(): array { return ['is_featured'=>'boolean','published_at'=>'datetime','starts_at'=>'datetime','ends_at'=>'datetime']; }
    public function page() { return $this->belongsTo(Page::class, 'page_id'); }
    public function translations() { return $this->hasMany(HeroSlideTranslation::class); }
}
