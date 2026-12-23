<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class ProjectType extends Model {
    protected $table = 'cms_project_types';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(ProjectTypeTranslation::class); }
    public function projects() { return $this->hasMany(Project::class, 'category_id'); }
}
