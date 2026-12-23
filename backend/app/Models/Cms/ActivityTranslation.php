<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ActivityTranslation extends Model {
    protected $table = 'cms_activity_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function activity() { return $this->belongsTo(Activity::class); }
}
