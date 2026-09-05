<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Http\Requests\AdminUpdateRequest;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::all();
        return view("dashboard.pages.admins.view" , compact("admins"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.pages.admins.add");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {

       $img_extension = $request->image->extension();
       $tmp_name = $_FILES['image']['tmp_name'];
        $new_image_name = md5(uniqid()) . "." . $img_extension;

       move_uploaded_file($tmp_name , storage_path("app/public/images/admins/$new_image_name"));

       Admin::create([
            "name" => $request->name ,
            "email" => $request->email ,
            "password" => $request->password ,
            "gender" => $request->gender ,
            "image" => $new_image_name ,
            "phone" => $request->phone ,
            "age" => $request->age ,
       ]);

       return to_route("admin.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        return view("dashboard.pages.admins.edit" , compact("admin"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminUpdateRequest $request, Admin $admin)
    {
        if($request->hasFile("image")){
            unlink(storage_path("app/public/images/admins/$admin->image"));

            $img_extension = $request->image->extension();
            $tmp_name = $_FILES['image']['tmp_name'];
            $new_image_name = md5(uniqid()) . "." . $img_extension;

            move_uploaded_file($tmp_name , storage_path("app/public/images/admins/$new_image_name"));

            Admin::where("id" , $admin->id)->update([
                "name" => $request->name ,
                "email" => $request->email ,
                "gender" => $request->gender ,
                "image" => $new_image_name ,
                "phone" => $request->phone ,
                "age" => $request->age
            ]);
        }else{
            Admin::where("id" , $admin->id)->update($request->except("_token" , "_method"));
        }

        return to_route("admin.index");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        unlink(storage_path("app/public/images/admins/$admin->image"));
        Admin::where("id" , $admin->id)->delete();

        return to_route("admin.index");
    }
}
