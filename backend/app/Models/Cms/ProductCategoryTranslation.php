<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ProductCategoryTranslation extends Model {
    protected $table = 'cms_product_category_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function category() { return $this->belongsTo(ProductCategory::class, 'category_id'); }
}
