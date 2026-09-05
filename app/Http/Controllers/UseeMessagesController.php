<?php

namespace App\Http\Controllers;

use App\Models\Users_Messages;
use Illuminate\Http\Request;

class UseeMessagesController extends Controller
{
    public function show_messages(){
        $user_messages = Users_Messages::with("user")->get();
        $num_unseen_ms = Users_Messages::where("view" , "0")->count();

        return view("dashboard.pages.messages" , compact("user_messages" , "num_unseen_ms"));
    }

    public function update_message(Request $request){
        Users_Messages::where("id" , $request->id)->update([
            "view" => "1"
        ]);
       return  Users_Messages::where("view" , "0")->count();
    }

    public function delete_message(int $id){
       Users_Messages::where("id" , $id)->delete();
       return to_route("dashboard.show.ms");
    }
}
