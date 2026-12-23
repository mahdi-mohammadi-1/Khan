<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class GalleryItemTranslation extends Model {
    protected $table = 'cms_gallery_item_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function galleryitem() { return $this->belongsTo(GalleryItem::class); }
}
