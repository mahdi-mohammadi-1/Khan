<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContactMessage extends Model {protected $fillable=['name','phone','email','subject','message','locale','status','ip_hash','user_agent','read_at','request_key'];protected function casts():array{return['read_at'=>'datetime','created_at'=>'datetime'];}}
