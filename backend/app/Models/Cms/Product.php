<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $table = 'cms_products';
    protected $guarded = ['id'];
    protected function casts(): array { return ['is_featured'=>'boolean','published_at'=>'datetime','starts_at'=>'datetime','ends_at'=>'datetime']; }
    public function category() { return $this->belongsTo(ProductCategory::class, 'category_id'); }
    public function translations() { return $this->hasMany(ProductTranslation::class); }
    public function mainImage() { return $this->belongsTo(MediaAsset::class, 'main_image_id'); }
    public function images() { return $this->hasMany(ProductImage::class); }
}
