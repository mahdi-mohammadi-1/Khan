<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class PageTranslation extends Model {
    protected $table = 'cms_page_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function page() { return $this->belongsTo(Page::class, 'page_id'); }
}
