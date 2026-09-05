<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users_Messages extends Model
{
   protected $fillable = [
    "message"  ,
    "view" ,
    "user_id" ,
   ];

   public function user(){
    return $this->belongsTo(EcommUser::class);
   }
}
