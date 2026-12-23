<?php
namespace App\Http\Middleware;
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;
class EnsurePublishPermission{public function handle(Request $request,Closure $next):Response{if(!in_array($request->method(),['GET','HEAD','OPTIONS'],true)&&$request->input('status')==='published')abort_unless($request->user()?->can('publish-content'),403,'Publishing permission required.');return $next($request);}}
