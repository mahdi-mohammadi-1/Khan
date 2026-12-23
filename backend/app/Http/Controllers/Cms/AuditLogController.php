<?php
namespace App\Http\Controllers\Cms;use App\Http\Controllers\Controller;use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;
class AuditLogController extends Controller{public function index(Request $r){$q=DB::table('cms_audit_logs')->leftJoin('users','users.id','=','cms_audit_logs.user_id')->select('cms_audit_logs.*','users.name as user_name')->orderByDesc('cms_audit_logs.id');if($r->filled('entity_type'))$q->where('entity_type',$r->string('entity_type'));return response()->json($q->paginate(30));}}
