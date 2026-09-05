<?php

namespace App\View\Components\ecomm;

use App\Models\EcommCart;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class navbar extends Component
{
    /**
     * Create a new component instance.
     */

    public $cart_products , $num_products_cart  ;

    public function __construct()
    {
        if(!Auth::guard("ecomm")->check()){
            return to_route("ludis.index");
        }else{

            // cart_products => all user's products
            $user_id = Auth::guard("ecomm")->user()->id;
            $this->cart_products = EcommCart::where("user_id" , $user_id)->with("product.cat" , "product.image")->get();

            // num_products_cart => number of products at cart
            $this->num_products_cart = EcommCart::where("user_id" , $user_id)->sum("count");


        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ecomm.navbar');
    }
}
