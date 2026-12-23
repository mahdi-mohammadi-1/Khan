<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductCategory extends Model {
    use SoftDeletes;
    protected $table = 'cms_product_categories';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(ProductCategoryTranslation::class, 'category_id'); }
    public function products() { return $this->hasMany(Product::class, 'category_id'); }
    public function children() { return $this->hasMany(ProductCategory::class, 'parent_id'); }
    public function parent() { return $this->belongsTo(ProductCategory::class, 'parent_id'); }
}
