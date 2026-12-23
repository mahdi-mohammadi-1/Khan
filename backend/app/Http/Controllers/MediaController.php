<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\UniqueConstraintViolationException;

class MediaController extends Controller
{
    public function show(string $path) {
        abort_if(str_contains($path, '..'), 404);
        abort_unless(Storage::disk('public')->exists($path), 404);
        return response()->file(Storage::disk('public')->path($path), ['Cache-Control' => 'public, max-age=31536000, immutable']);
    }
    public function index(): JsonResponse { return response()->json(['data'=>DB::table('media_assets')->orderByDesc('id')->paginate(200)],headers:['Cache-Control'=>'no-store']); }
    public function store(Request $request): JsonResponse {
        $file=$request->validate(['file'=>['required','file','mimes:jpg,jpeg,png,webp,pdf','max:12288']])['file'];
        $isPdf=$file->getMimeType()==='application/pdf';
        $dimensions=$isPdf?null:@getimagesize($file->getRealPath()); abort_unless($isPdf||$dimensions,422,'فایل معتبر نیست.');
        $sha256 = hash_file('sha256', $file->getRealPath());
        $existing = DB::table('media_assets')->where('sha256', $sha256)->first();
        if ($existing) {
            return response()->json(['data' => $existing, 'url' => '/storage/media/'.$existing->path], 200);
        }

        $name=Str::slug(pathinfo($file->getClientOriginalName(),PATHINFO_FILENAME)) ?: 'image';
        $path=$file->storeAs('media',now()->format('Y/m').'/'.$name.'-'.Str::lower(Str::random(10)).'.'.$file->guessExtension(),'public');
        try {
            $id=DB::table('media_assets')->insertGetId(['user_id'=>$request->user()->id,'name'=>$file->getClientOriginalName(),'path'=>$path,'sha256'=>$sha256,'mime'=>$file->getMimeType(),'size'=>$file->getSize(),'width'=>$dimensions[0]??null,'height'=>$dimensions[1]??null,'created_at'=>now(),'updated_at'=>now()]);
        } catch (UniqueConstraintViolationException $exception) {
            Storage::disk('public')->delete($path);
            $existing = DB::table('media_assets')->where('sha256', $sha256)->first();
            if (! $existing) {
                throw $exception;
            }
            return response()->json(['data' => $existing, 'url' => '/storage/media/'.$existing->path], 200);
        }
        return response()->json(['data'=>DB::table('media_assets')->find($id),'url'=>'/storage/media/'.$path],201);
    }
    public function destroy(int $media): JsonResponse {
        $item=DB::table('media_assets')->find($media); abort_unless($item,404); $references=[['cms_page_sections','image_id'],['cms_page_sections','mobile_image_id'],['cms_page_section_items','image_id'],['cms_products','main_image_id'],['cms_product_images','media_id'],['cms_product_categories','image_id'],['cms_news_articles','image_id'],['cms_projects','image_id'],['cms_hero_slides','desktop_image_id'],['cms_hero_slides','mobile_image_id'],['cms_services','image_id'],['cms_activities','image_id'],['cms_partners','image_id'],['cms_target_markets','image_id'],['cms_gallery_items','image_id'],['cms_team_members','photo_id'],['cms_documents','file_id'],['cms_brands','logo_id']]; foreach($references as [$table,$column]) if(DB::getSchemaBuilder()->hasTable($table)&&DB::table($table)->where($column,$media)->exists()) return response()->json(['message'=>'این تصویر در محتوای سایت استفاده شده و قابل حذف نیست.'],422); Storage::disk('public')->delete($item->path); DB::table('media_assets')->where('id',$media)->delete();
        return response()->json(['deleted'=>true]);
    }
}
