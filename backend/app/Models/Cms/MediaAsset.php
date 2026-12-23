<?php
namespace App\Models\Cms;use Illuminate\Database\Eloquent\Model;
class MediaAsset extends Model{protected $table='media_assets';protected $guarded=['id'];public function getUrlAttribute():string{return '/storage/media/'.$this->path;}}
