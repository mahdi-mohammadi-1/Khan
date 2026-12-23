<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Service extends Model {
    protected $table = 'cms_services';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(ServiceTranslation::class); }
}
