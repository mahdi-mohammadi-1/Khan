<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ProductTranslation extends Model {
    protected $table = 'cms_product_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function product() { return $this->belongsTo(Product::class, 'product_id'); }
}
