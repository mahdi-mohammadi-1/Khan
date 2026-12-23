<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ProjectTypeTranslation extends Model {
    protected $table = 'cms_project_type_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function projecttype() { return $this->belongsTo(ProjectType::class); }
}
