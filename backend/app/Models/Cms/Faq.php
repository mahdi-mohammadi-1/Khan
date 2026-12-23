<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Faq extends Model {
    protected $table = 'cms_faqs';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(FaqTranslation::class); }
}
