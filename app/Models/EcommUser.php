<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class EcommUser extends Authenticatable
{
    protected $fillable = [
        'user_name' ,
        'user_email' ,
        'user_phone' ,
        'user_age' ,
        'user_password' ,
        'user_gender' ,
        'user_image' ,
    ];

    public function getAuthPassword(){
        return $this->user_password;
    }

     protected $hidden = [
        'user_password',
    ];

    protected function casts(): array
    {
        return [
            'user_password' => 'hashed',
        ];
    }

    public function message(){
        return $this->hasMany(Users_Messages::class);
    }
}
