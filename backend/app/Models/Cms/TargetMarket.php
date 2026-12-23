<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class TargetMarket extends Model {
    protected $table = 'cms_target_markets';
    protected $guarded = ['id'];
    
    public function translations() { return $this->hasMany(TargetMarketTranslation::class); }
}
