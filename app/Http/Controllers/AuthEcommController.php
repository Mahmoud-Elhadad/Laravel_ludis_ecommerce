<?php

namespace App\Http\Controllers;

use App\Http\Requests\EcommUserRequest;
use App\Models\EcommUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthEcommController extends Controller
{
     public function ecomm_signUp(){
        return view("ecomm.pages.ecomm_signUp");
    }

    public function store_user_db(EcommUserRequest $request){
       EcommUser::create($request->except("_token" , "_confirm"));
       return to_route("ecomm.login");
    }

    public function ecomm_login(){
        return view("ecomm.pages.ecomm_login");
    }

    public function ecomm_check(Request $request){

    $cerdentials = [
        "user_email" => $request->user_email ,
        "password" => $request->user_password
    ];

        if(Auth::guard('ecomm')->attempt($cerdentials)){
            return to_route("ludis.index");
        }else{
            return to_route("ecomm.login")->with("erorr" , "E-mail or Password are not valid");
        }
    }

    public function ecomm_logout(){
        
        Auth::guard("ecomm")->logout();
        return to_route("ecomm.login");
    }
}
