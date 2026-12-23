<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ProductImage extends Model {
    protected $table = 'cms_product_images';
    public $timestamps = false;
    protected $guarded = ['id'];
    
    public function product() { return $this->belongsTo(Product::class, 'product_id'); }
    public function media() { return $this->belongsTo(MediaAsset::class, 'media_id'); }
}
