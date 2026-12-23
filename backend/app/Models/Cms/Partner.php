<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Partner extends Model {
    protected $table = 'cms_partners';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(PartnerTranslation::class); }
}
