<?php

namespace App\Http\Controllers;


use App\Models\EcommCart;
use App\Models\EcommUser;
use App\Models\EcommWhilist;
use App\Models\Product;
use App\Models\Users_Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EcommController extends Controller
{
    public function index(){


       $products = Product::with("cat" , "image")-> orderBy("created_at" , 'desc') ->paginate(8);
       $best_products_sold = Product::orderByDesc("sold_quantity")->take(4)->get();
       $urban_products = Product::whereHas("cat" , function($query){
        $query->where("cat_name" , "phones");
      })->with("image" , "cat")-> orderBy("created_at" , 'desc') ->limit(4)->get();

        return view("ecomm.pages.index" , compact("products" , "best_products_sold" , "urban_products"));
    }

    public function product_details(int $id){
        $product = Product::with("cat" , "image")->find($id);
         $cat_id = $product->cat_id;

       $category_products = Product::where("cat_id" , $cat_id)->where("id" , "!=" , $product->id)->with("image")->get();
        return view("ecomm.pages.product_details" , compact("product" , "category_products"));
    }



    public function show_contact(){
        return view("ecomm.pages.contact");
    }

    public function store_message(Request $request) {
        if(Auth::guard("ecomm")->check()){
            Users_Messages::create([
                "message" => $request->message ,
                "view" => "0" ,
                "user_id" => Auth::guard("ecomm")->user()->id
            ]);
            return to_route("contact.show")->with("ms_success" , "Your message was successfully received");
        }else{
            return to_route("ecomm.login");
        }
    }

    public function store_cart(Request $request){
        $product_id = $request->product_id;
        $user_id = Auth::guard("ecomm")->user()->id;
        $count = $request->num_count;

         if($count <= 0){
            $count = 1;
         }

         $product = Product::find($product_id);
         if(!$product){
            return "This product is not found.";
         }

         if($product->count < $count){
            return "The available quantity is insufficient.";
         }


        $cart_first = EcommCart::where("user_id" , $user_id)->where("product_id" , $product_id)->first();

        if(! $cart_first){
            EcommCart::create([
                "user_id" => $user_id ,
                "product_id" => $product_id ,
                "count" => $count
            ]);
        }else{
            if($product->count < ($cart_first->count + $count)){
                return "The available quantity is insufficient.";
            }
            $cart_first->increment("count" , $count);
        }

            $product->decrement("count" , $count);
            $product->increment("sold_quantity" , $count);

    }


    public function delete_from_cart(Request $request){
        $cart_id = $request->cart_id;

        $cart = EcommCart::find($cart_id);

        if($cart){
            $product = Product::find($cart->product_id);
            if($product){
                $product->decrement("sold_quantity" , $cart->count);
                $product->increment("count" , $cart->count);
            }

            $cart->delete();
        }


    }

    public function ecomm_cart(){
        if(Auth::guard("ecomm")->check()){
            $user_id = Auth::guard("ecomm")->user()->id;
            $cart_user = EcommCart::where("user_id" , $user_id)->with("product.image" , "product.cat")->get();
            return view("ecomm.pages.ecomm_cart" , compact("cart_user"));
        }else{
            return to_route("ecomm.login");
        }
    }

    public function delete_all_cart(){
        if(Auth::guard("ecomm")->check()){
            $user_id = Auth::guard("ecomm")->user()->id;
            $cart_products = EcommCart::where("user_id" , $user_id)->with("product")->get();

           if($cart_products){
             foreach ($cart_products as  $cart) {
                $product = Product::find($cart->product->id);
                if($product){
                    $product->decrement("sold_quantity" , $cart->count);
                    $product->increment("count" , $cart->count);
                }
                $cart->delete();
             }
           }
           return to_route("ecomm.cart");

        }else{
            return to_route("ecomm.login");
        }
    }

    public function update_cart(Request $request){

            $user_id = Auth::guard("ecomm")->user()->id;

            for ($i=0; $i < count($request->products_count); $i++) {

                $product_id = $request->products_count[$i]['product_id'];
                $quantity = (int) $request->products_count[$i]['quantity'];

                if($quantity <= 0){
                    $quantity = 1;
                }

                $product = Product::find($product_id);
                $cart = EcommCart::where("user_id" , $user_id)->where("product_id" , $product_id)->first();

                if(! $product || ! $cart){
                    continue;
                }

                $diff = $quantity - $cart->count;

                if($diff > 0){
                    if($product->count < $diff){
                        return "The available quantity is insufficient.";
                    }

                    $product->decrement("count" , $diff);
                    $product->increment("sold_quantity" , $diff);
                }elseif($diff < 0){
                    $product->increment("count" , abs($diff));
                    $product->decrement("sold_quantity" , abs($diff));
                }

                $cart->update([
                    "count" => $quantity
                ]);

            }


    }


    public function ecomm_whilist(){
        $user_id = Auth::guard("ecomm")->user()->id;
         $all_whilists = EcommWhilist::where("user_id" , $user_id)->with("product.image" , "product.cat")->get();
        return view("ecomm.pages.ecomm_whilist" , compact("all_whilists"));
    }

    public function store_whilist(Request $request){
        $user_id = Auth::guard("ecomm")->user()->id;
        $product_id = $request->product_id;
        $whilist = EcommWhilist::where("user_id" , $user_id)->where("product_id" , $product_id)->first();

        if(! $whilist){

            EcommWhilist::create([
                "user_id" => $user_id ,
                "product_id" => $product_id
            ]);

             return "Item is added successfully!";
        }else{
            return "Item is aleardy exists";
        }

    }

    public function remove_whilist(Request $request){
        $whilist_id = $request->whilist_id;

        EcommWhilist::where("id" , $whilist_id)->delete();
    }

    public function delete_all_whilist(){
        $user_id = Auth::guard("ecomm")->user()->id;
        EcommWhilist::where("user_id" , $user_id)->delete();
        return to_route("ecomm.whilist");
    }

    public function show_profile(){
        $user_id = Auth::guard("ecomm")->user()->id;
        $user = EcommUser::find($user_id);

        $num_cart = EcommCart::where("user_id" , $user_id)->count();
        $num_whilist = EcommWhilist::where("user_id" , $user_id)->count();

        return view("ecomm.pages.Myprofile" , compact("user" , "num_cart" , "num_whilist"));
    }

    public function show_edit_profile(){
        $user_id = Auth::guard("ecomm")->user()->id;
        $user = EcommUser::find($user_id);

        $num_cart = EcommCart::where("user_id" , $user_id)->count();
        $num_whilist = EcommWhilist::where("user_id" , $user_id)->count();

        return view("ecomm.pages.edit_myProfile" , compact("user" , "num_cart" , "num_whilist"));
    }

    public function update_profile(Request $request , int $id){
        EcommUser::where("id" , $id)->update($request->except("_token" , "_method"));
        return to_route("show.profile");
    }

    public function show_account(){

        $user_id = Auth::guard("ecomm")->user()->id;
        $user = EcommUser::find($user_id);

        $num_cart = EcommCart::where("user_id" , $user_id)->count();
        $num_whilist = EcommWhilist::where("user_id" , $user_id)->count();

        $user_orders = EcommCart::where("user_id" , $user_id)->with("product.image")->get();

        return view("ecomm.pages.myAccount" , compact("user" , "num_cart" , "num_whilist" , "user_orders"));
    }

    public function shop_full_products(){

         $all_products = Product::with("image" , "cat")->paginate(8);

        return view("ecomm.pages.show_AllProducts" , compact("all_products"));
    }

    public function show_about_page(){
        return view("ecomm.pages.about");
    }
}


