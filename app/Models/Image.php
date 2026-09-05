<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        "img_name" , "product_id"
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public static function saveImage(int $product_id){
        $all_images_name = $_FILES['image']['name'];
        foreach ($all_images_name as $key => $image_name) {
            $tmp_name = $_FILES['image']['tmp_name'][$key];
            $extension = pathinfo($image_name , PATHINFO_EXTENSION);
            $new_image_name = md5(uniqid()) . "." . $extension;
            move_uploaded_file($tmp_name , storage_path("app/public/images/products/$new_image_name"));

            Image::create([
                "img_name" => $new_image_name ,
                "product_id" => $product_id
            ]);
        }
    }

    public static function deleteImage(int $product_id){
        $all_images_name = Image::where("product_id" , $product_id)->pluck("img_name");
        foreach ($all_images_name as $image_name) {
            unlink(storage_path("app/public/images/products/$image_name"));
        }
        Image::where("product_id" , $product_id)->delete();
    }
}
