<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Image;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = Product::with("image" , "cat")->get();
        return view("dashboard.pages.products.product_view" , compact("products"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = Category::all();
        return view("dashboard.pages.products.product_add" , compact("cats"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {

       $product_db = Product::create($request->except("_token" , "image"));

       Image::saveImage( $product_db->id);

       return to_route("product.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $cats = Category::all();
        return view("dashboard.pages.products.product_edit" , compact("cats" , "product"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, Product $product)
    {
       if($request->hasFile("image")){

            Product::where("id" , $product->id)->update($request->except("_token" , "_method" , "image"));
            Image::deleteImage($product->id);
            Image::saveImage($product->id);

       }else{
            Product::where("id" , $product->id)->update($request->except("_token" , "_method"));
       }

       return to_route("product.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Image::deleteImage($product->id);
       Product::where("id" , $product->id)->delete();

       return to_route("product.index");
    }
}
