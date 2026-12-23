<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class FaqTranslation extends Model {
    protected $table = 'cms_faq_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function faq() { return $this->belongsTo(Faq::class); }
}
