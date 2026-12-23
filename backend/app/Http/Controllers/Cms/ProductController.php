<?php
namespace App\Http\Controllers\Cms;
use App\Http\Controllers\Controller;use App\Http\Requests\Cms\ProductRequest;use App\Models\Cms\Product;use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;
class ProductController extends Controller{
 private function query(){return Product::with(['category.translations','translations','images.media','mainImage'])->orderBy('sort_order');}
 public function publicIndex(Request $r){$locale=in_array($r->get('locale'),['en','fa','ru'],true)?$r->get('locale'):'en';$rows=$this->query()->where('status','published')->whereHas('category')->when($r->filled('category'),fn($q)=>$q->whereHas('category',fn($x)=>$x->where('slug',$r->get('category'))))->get();return response()->json(['data'=>$rows->map(fn($p)=>$this->localized($p,$locale))]);}
 public function publicShow(Request $r,string $slug){$locale=in_array($r->get('locale'),['en','fa','ru'],true)?$r->get('locale'):'en';$p=$this->query()->where('status','published')->whereHas('category')->where('slug',$slug)->firstOrFail();return response()->json(['data'=>$this->localized($p,$locale)]);}
 public function index(){return response()->json(['data'=>$this->query()->get()]);}
 public function store(ProductRequest $r){return DB::transaction(function()use($r){$p=Product::create($this->base($r));$this->sync($p,$r);return response()->json(['data'=>$p->load(['translations','images'])],201);});}
 public function update(ProductRequest $r,Product $product){return DB::transaction(function()use($r,$product){$product->update($this->base($r));$this->sync($product,$r);return response()->json(['data'=>$product->fresh()->load(['translations','images'])]);});}
 public function destroy(Product $product){$product->delete();return response()->json(['deleted'=>true]);}
 private function base($r){return $r->safe()->only(['slug','category_id','placement','main_image_id','is_featured','status','sort_order'])+['published_at'=>$r->status==='published'?now():null];}
 private function sync($p,$r){foreach(['en','fa','ru'] as $locale)$p->translations()->updateOrCreate(['locale'=>$locale],$r->input("translations.$locale"));$p->images()->delete();foreach($r->input('gallery',[]) as $i=>$media)$p->images()->create(['media_id'=>$media,'sort_order'=>$i]);}
 private function localized($p,$l){$t=$p->translations->firstWhere('locale',$l)??$p->translations->firstWhere('locale','en');$ct=$p->category?->translations?->firstWhere('locale',$l)??$p->category?->translations?->firstWhere('locale','en');return['id'=>$p->id,'slug'=>$p->slug,'placement'=>$p->placement,'categoryId'=>$p->category_id,'categorySlug'=>$p->category?->slug,'categoryName'=>$ct?->name,'isFeatured'=>$p->is_featured,'imageId'=>$p->main_image_id,'imageUrl'=>$p->mainImage?->url,'name'=>$t?->name,'summary'=>$t?->summary,'description'=>$t?->description,'origin'=>$t?->origin,'packaging'=>$t?->packaging,'gallery'=>$p->images->map(fn($i)=>['id'=>$i->media_id,'url'=>$i->media?->url])];}
}
