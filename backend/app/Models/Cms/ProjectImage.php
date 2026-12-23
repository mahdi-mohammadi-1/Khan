<?php
namespace App\Models\Cms;use Illuminate\Database\Eloquent\Model;
class ProjectImage extends Model{protected $table='cms_project_images';public $timestamps=false;protected $guarded=['id'];public function project(){return $this->belongsTo(Project::class);}public function media(){return $this->belongsTo(MediaAsset::class);}}
