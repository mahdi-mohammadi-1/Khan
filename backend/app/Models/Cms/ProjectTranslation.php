<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ProjectTranslation extends Model {
    protected $table = 'cms_project_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function project() { return $this->belongsTo(Project::class); }
}
