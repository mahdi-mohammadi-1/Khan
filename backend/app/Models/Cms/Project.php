<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class Project extends Model {
    protected $table = 'cms_projects';
    protected $guarded = ['id'];
    protected function casts(): array { return ['is_featured'=>'boolean','published_at'=>'datetime','starts_at'=>'datetime','ends_at'=>'datetime']; }
    public function category() { return $this->belongsTo(ProjectType::class, 'category_id'); }
    public function translations() { return $this->hasMany(ProjectTranslation::class); }
    public function images() { return $this->hasMany(ProjectImage::class)->orderBy('sort_order'); }
}
