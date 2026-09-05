<?php

use App\Http\Controllers\AuthEcommController;
use App\Http\Controllers\EcommController;
use App\Http\Middleware\CartMidlleware;
use App\Http\Middleware\EcommAuthMiddleware;
use Illuminate\Support\Facades\Route;


// routing for ecomm pages

Route::get("/" , [EcommController::class , "index"])->name("ludis.index");

Route::get("productDetails/{id}" , [EcommController::class , "product_details"])->name("product.details");

Route::get("showContact" , [EcommController::class , "show_contact"])->name("contact.show");

Route::post("storeMs" , [EcommController::class , "store_message"])->name("message.store");


// sign up & store info

Route::get("ecommSignUp" , [AuthEcommController::class , "ecomm_signUp"])->name("ecomm.signUp")->middleware(EcommAuthMiddleware::class);;
Route::get("ecommLogin" , [AuthEcommController::class , "ecomm_login"])->name("ecomm.login")->middleware(EcommAuthMiddleware::class);
Route::post("ecommCheck" , [AuthEcommController::class , "ecomm_check"])->name("ecomm.check");

Route::post("storeUser" , [AuthEcommController::class , "store_user_db"])->name("user.store");

// signin $ check info






Route::middleware(CartMidlleware::class)->group(function(){

    Route::get("ecommLogout" , [AuthEcommController::class , "ecomm_logout"])->name("ecomm.logout");


    Route::get("ecommCart" , [EcommController::class , "ecomm_cart"])->name("ecomm.cart");
    Route::post("storeCart" , [EcommController::class , "store_cart"])->name("store.cart");
    Route::post("deleteCart" , [EcommController::class , "delete_from_cart"])->name("delete.cart");
    Route::delete("deleteAllCart" , [EcommController::class , "delete_all_cart"])->name("ecomm.deleteCart");
    Route::post("updateCart" , [EcommController::class , "update_cart"])->name("ecomm.updateCart");


      Route::get("ecommWhilist" , [EcommController::class , "ecomm_whilist"])->name("ecomm.whilist");
      Route::post("storeWhilist" , [EcommController::class , "store_whilist"])->name("store.whilist");
      Route::post("removeWhilist" , [EcommController::class , "remove_whilist"])->name("remove.whilist");
      Route::delete("deleteAllWhilist" , [EcommController::class , "delete_all_whilist"])->name("ecomm.deleteWhilist");

      Route::get("myProfile" , [EcommController::class , "show_profile"])->name("show.profile");
      Route::get("editMyProfile" , [EcommController::class , "show_edit_profile"])->name("show.edit.profile");
      Route::put("updateMyProfile/{id}" , [EcommController::class , "update_profile"])->name("update.profile");

      Route::get("myAccount" , [EcommController::class , "show_account"])->name(("show.account"));

  });


  Route::get("showAllProducts" , [EcommController::class , "shop_full_products"])->name("shop.allProducts");
  Route::get("about" , [EcommController::class , "show_about_page"])->name("show.about");
