<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Activity extends Model {
    protected $table = 'cms_activities';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(ActivityTranslation::class); }
}
