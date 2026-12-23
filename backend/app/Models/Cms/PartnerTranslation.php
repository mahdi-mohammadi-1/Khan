<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class PartnerTranslation extends Model {
    protected $table = 'cms_partner_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function partner() { return $this->belongsTo(Partner::class); }
}
