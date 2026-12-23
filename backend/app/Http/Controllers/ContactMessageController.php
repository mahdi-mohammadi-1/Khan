<?php
namespace App\Http\Controllers;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
class ContactMessageController extends Controller {
 public function store(Request $request):JsonResponse{$requestKey=Validator::make(['request_key'=>$request->header('Idempotency-Key')],['request_key'=>['required','string','max:64']])->validate()['request_key'];$data=$request->validate(['name'=>['required','string','max:120'],'phone'=>['nullable','string','max:60'],'email'=>['required','email','max:190'],'subject'=>['nullable','string','max:190'],'message'=>['required','string','min:5','max:5000'],'locale'=>['nullable',Rule::in(['fa','en','ru'])]]);$data['request_key']=$requestKey;$data['ip_hash']=hash('sha256',($request->ip()??'').'|'.config('app.key'));$data['user_agent']=mb_substr((string)$request->userAgent(),0,1000);$row=ContactMessage::firstOrCreate(['request_key'=>$requestKey],$data);return response()->json(['message'=>'پیام شما ثبت شد.','id'=>$row->id],$row->wasRecentlyCreated?201:200,['Cache-Control'=>'no-store']);}
 public function index(Request $request):JsonResponse{$q=ContactMessage::query()->latest();if($request->filled('status'))$q->where('status',$request->string('status'));if($request->filled('search')){$term='%'.$request->string('search').'%';$q->where(fn($x)=>$x->where('name','like',$term)->orWhere('email','like',$term)->orWhere('phone','like',$term)->orWhere('subject','like',$term)->orWhere('message','like',$term));}return response()->json($q->paginate(min(max($request->integer('perPage',20),1),100)),headers:['Cache-Control'=>'no-store']);}
 public function update(Request $request,ContactMessage $message):JsonResponse{$data=$request->validate(['status'=>['required',Rule::in(['new','read','replied','archived'])]]);$message->update($data+['read_at'=>$data['status']==='new'?null:($message->read_at??now())]);return response()->json($message->fresh(),headers:['Cache-Control'=>'no-store']);}
 public function destroy(ContactMessage $message):JsonResponse{$message->delete();return response()->json(['deleted'=>true],headers:['Cache-Control'=>'no-store']);}
}
