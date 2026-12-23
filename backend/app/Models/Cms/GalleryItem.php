<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class GalleryItem extends Model {
    protected $table = 'cms_gallery_items';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(GalleryItemTranslation::class); }
}
