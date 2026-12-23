<?php
namespace App\Models\Cms;
use Illuminate\Database\Eloquent\Model;
class TargetMarketTranslation extends Model {
    protected $table = 'cms_target_market_translations';
    protected $guarded = ['id'];
    public $timestamps = false;
    
    public function targetmarket() { return $this->belongsTo(TargetMarket::class); }
}
