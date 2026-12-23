<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MigrateLegacySettings extends Command
{
    protected $signature='cms:migrate-settings';
    protected $description='Move typed legacy settings into CMS V2 services, activities, markets and heroes';

    public function handle(): int
    {
        $settings=DB::table('site_settings_relational')->get()->groupBy(fn($r)=>$r->group_key.'|'.$r->field_key);
        $value=function(string $group,string $key,string $locale)use($settings){$rows=$settings->get($group.'|'.$key,collect());$row=$rows->firstWhere('locale',$locale);if($row)return(string)$row->value;$en=$rows->firstWhere('locale','en');return(string)($en->value??'');};
        DB::transaction(function()use($value){
            for($i=0;$i<4;$i++)$this->collection('cms_services','cms_service_translations','service_id','home-service-'.$i,$i,['title'=>'home|services.items.'.$i.'.title','summary'=>'home|services.items.'.$i.'.brief','description'=>'home|services.items.'.$i.'.copy'],$value);
            foreach([['import','Import'],['export','Export'],['sourcing','Sourcing'],['quality','Quality']]as$i=>$item)$this->collection('cms_activities','cms_activity_translations','activity_id',strtolower($item[0]),$i,['title'=>'company|principles.'.$i.'.title','summary'=>'company|principles.'.$i.'.text','description'=>'activities|'.strtolower($item[0])],$value);
            for($i=0;$i<6;$i++)$this->collection('cms_target_markets','cms_target_market_translations','target_market_id','market-'.$i,$i,['title'=>'pages|markets.countries.'.$i.'.name','summary'=>'pages|markets.countries.'.$i.'.code','description'=>'pages|markets.countries.'.$i.'.name'],$value);
            $pages=DB::table('cms_pages')->get()->keyBy('key');
            $slides=DB::table('site_slides')->where('is_active',1)->orderBy('sort_order')->get();
            foreach($slides as$i=>$slide)$this->hero($pages->get('home'),$i,['fa'=>[$slide->title_fa,$slide->description_fa],'en'=>[$slide->title_en,$slide->description_en],'ru'=>[$slide->title_en,$slide->description_en]],$this->media($slide->image));
            foreach(['products'=>'productsPage','projects'=>'projectsPage','news'=>'newsPage','contact'=>'contactPage']as$key=>$prefix){$page=$pages->get($key);if(!$page)continue;$image=$value('pages',$prefix.'.hero.image','en');$translations=[];foreach(['en','fa','ru']as$l)$translations[$l]=[$value('pages',$prefix.'.hero.title',$l),$value('pages',$prefix.'.hero.description',$l)];$this->hero($page,0,$translations,$this->media($image));}
        });
        $this->info('Legacy settings migrated to typed V2 modules.');return self::SUCCESS;
    }
    private function collection(string$table,string$tt,string$fk,string$slug,int$order,array$fields,$value):void{DB::table($table)->updateOrInsert(['slug'=>$slug],['status'=>'draft','sort_order'=>$order,'created_at'=>now(),'updated_at'=>now()]);$id=DB::table($table)->where('slug',$slug)->value('id');foreach(['en','fa','ru']as$l){$data=[];foreach($fields as$column=>$source){[$group,$key]=explode('|',$source,2);$data[$column]=$value($group,$key,$l);}$data['title']=$data['title']?:Str::headline($slug);DB::table($tt)->updateOrInsert([$fk=>$id,'locale'=>$l],$data);}}
    private function hero($page,int$order,array$translations,?int$image):void{if(!$page)return;DB::table('cms_hero_slides')->updateOrInsert(['page_id'=>$page->id,'sort_order'=>$order],['desktop_image_id'=>$image,'mobile_image_id'=>$image,'status'=>'draft','updated_at'=>now(),'created_at'=>now()]);$id=DB::table('cms_hero_slides')->where(['page_id'=>$page->id,'sort_order'=>$order])->value('id');foreach($translations as$l=>$v)DB::table('cms_hero_slide_translations')->updateOrInsert(['hero_slide_id'=>$id,'locale'=>$l],['title'=>$v[0]?:$page->key,'description'=>$v[1]??'']);}
    private function media(?string$path):?int{if(!$path)return null;$map=['/images/hero-trade.webp'=>'/images/diverse/unsplash-cargo-port-containers-retail-go-1.jpg','/images/trade-warehouse.webp'=>'/images/diverse/site-pexels-com-photo-warehouse-products-3.jpg','/images/trade-cargo.webp'=>'/images/diverse/unsplash-cargo-port-containers-retail-go-2.jpg'];$path=$map[$path]??$path;return DB::table('media_assets')->where('name','legacy:'.$path)->value('id');}
}
