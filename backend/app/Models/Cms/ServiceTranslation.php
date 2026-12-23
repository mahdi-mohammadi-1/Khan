<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ServiceTranslation extends Model {
    protected $table = 'cms_service_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function service() { return $this->belongsTo(Service::class); }
}
