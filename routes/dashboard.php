<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UseeMessagesController;
use App\Http\Middleware\AuthAdminMiddleware;
use App\Http\Middleware\LoginAdminMiddleware;
use Illuminate\Support\Facades\Route;

    Route::middleware(AuthAdminMiddleware::class)->group(function(){

        Route::get("index" , function(){
            return view("dashboard.pages.index");
        })->name("index");

        Route::resource("admin" , AdminController::class);

        Route::resource("cat" , CategoryController::class);

        Route::resource("product" , ProductController::class);

        Route::get("logout" , [AuthController::class , "logout"])->name("logout");

        Route::get("showMs" , [UseeMessagesController::class , "show_messages"])->name("dashboard.show.ms");

        Route::post("updateMs" , [UseeMessagesController::class , "update_message"])->name("update.message");

        Route::delete("deleteMs/{id}" , [UseeMessagesController::class , "delete_message"])->name("delete.message");
    });


    Route::get("login" , [AuthController::class , "show_login_form"])->name("login.form")->middleware(LoginAdminMiddleware::class);
    Route::post("check" , [AuthController::class , "check"])->name("login.check");
?>
