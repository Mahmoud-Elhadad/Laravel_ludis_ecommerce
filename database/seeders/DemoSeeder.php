<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\EcommUser;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

/**
 * Demo catalog for the public deployment.
 *
 * The repository ships without a database dump, so this fills the storefront
 * with a small, believable catalog. Product photos live in
 * database/seed-assets/products and are copied into
 * storage/app/public/images/products, which is what the views read through
 * asset('storage/images/products/...').
 *
 * It is safe to run on every boot: categories and products are looked up before
 * they are created, and the image files are copied again whenever the container
 * starts with an empty storage folder.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $targetDir = storage_path('app/public/images/products');
        File::ensureDirectoryExists($targetDir);

        $catNames = ['phones', 'electronics', 'fashion', 'home'];
        foreach ($catNames as $catName) {
            Category::firstOrCreate(['cat_name' => $catName]);
        }
        $cats = Category::whereIn('cat_name', $catNames)->get()->keyBy('cat_name');

        $items = [
            ['iPad 10.9" (2022)', 'phones', 449.00, 10, 20, 14, 'tablet-ipad.jpg'],
            ['Apple Watch Series 8', 'phones', 399.00, 15, 18, 11, 'watch-apple.jpg'],
            ['LED Monitor 27"', 'electronics', 229.00, 20, 15, 9, 'monitor-led.jpg'],
            ['Portable Bluetooth Speaker', 'electronics', 59.00, 20, 25, 21, 'item-1.jpg'],
            ['Mini Round Bluetooth Speaker', 'electronics', 39.00, 15, 30, 17, 'item-2.jpg'],
            ['Eames Lounge Chair', 'home', 649.00, 5, 6, 4, 'chair-eames.jpg'],
            ['Urban Leather Backpack', 'fashion', 89.00, 10, 18, 12, 'item-3.jpg'],
            ['Waterproof Hiking Boots', 'fashion', 129.00, 25, 12, 8, 'item-4.jpg'],
            ['Classic Leather Belt', 'fashion', 35.00, 0, 40, 22, 'item-5.jpg'],
            ['Tortoise Frame Sunglasses', 'fashion', 75.00, 15, 22, 16, 'item-7.jpg'],
            ['Trail Running Shoes', 'fashion', 119.00, 30, 15, 19, 'item-9.jpg'],
            ['Weekender Duffel Bag', 'fashion', 95.00, 10, 14, 13, 'item-10.jpg'],
            ['Leather Tote Handbag', 'fashion', 110.00, 20, 11, 15, 'item-11.jpg'],
            ['Cotton Baseball Cap', 'fashion', 25.00, 0, 50, 20, 'item-12.jpg'],
        ];

        foreach ($items as [$name, $catName, $price, $sale, $count, $sold, $image]) {
            $cat = $cats->get($catName);
            if (! $cat) {
                continue;
            }

            $product = Product::firstOrCreate(
                ['product_name' => $name],
                [
                    'price' => $price,
                    'sale' => $sale,
                    'count' => $count,
                    'cat_id' => $cat->id,
                ]
            );

            // sold_quantity is not mass assignable, so it is set directly.
            if ($product->wasRecentlyCreated) {
                $product->sold_quantity = $sold;
                $product->save();
            }

            $sourcePath = base_path('database/seed-assets/products/'.$image);
            if (! File::exists($sourcePath)) {
                continue;
            }

            $fileName = 'demo-'.$image;
            $targetPath = $targetDir.'/'.$fileName;
            if (! File::exists($targetPath)) {
                File::copy($sourcePath, $targetPath);
            }

            Image::firstOrCreate(['product_id' => $product->id, 'img_name' => $fileName]);
        }

        EcommUser::firstOrCreate(
            ['user_email' => 'demo@example.com'],
            [
                'user_name' => 'Demo Customer',
                'user_phone' => '01000000000',
                'user_age' => 25,
                'user_password' => Hash::make('password'),
                'user_gender' => 'male',
                'user_image' => 'avatar.jpg',
            ]
        );
    }
}
