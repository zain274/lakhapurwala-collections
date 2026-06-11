<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Men', 'Women', 'Kids', 'Accessories'];
        $sizes      = ['S', 'M', 'L', 'XL', 'XXL'];
        $colors     = ['Black', 'White', 'Navy', 'Beige', 'Red', 'Grey', 'Green', 'Blue'];

        $products = [
            // Product 1-15: Men's Collection
            ['name' => 'Classic White Kurta', 'category' => 'Men', 'price' => 1499, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_1.jpg'],
            ['name' => 'Slim Fit Dress Shirt', 'category' => 'Men', 'price' => 1899, 'sale_price' => 1499, 'is_featured' => false, 'image' => 'product_2.jpg'],
            ['name' => 'Casual Chino Trousers', 'category' => 'Men', 'price' => 2199, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_3.jpg'],
            ['name' => 'Premium Linen Shirt', 'category' => 'Men', 'price' => 2499, 'sale_price' => 1999, 'is_featured' => false, 'image' => 'product_4.jpg'],
            ['name' => 'Men\'s Polo T-Shirt', 'category' => 'Men', 'price' => 999, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_5.jpg'],
            ['name' => 'Formal Blazer', 'category' => 'Men', 'price' => 5999, 'sale_price' => 4999, 'is_featured' => true, 'image' => 'product_6.jpg'],
            ['name' => 'Denim Jeans Slim Cut', 'category' => 'Men', 'price' => 2999, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_7.jpg'],
            ['name' => 'Graphic Print Tee', 'category' => 'Men', 'price' => 799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_8.jpg'],
            ['name' => 'Embroidered Shalwar Kameez', 'category' => 'Men', 'price' => 3499, 'sale_price' => 2999, 'is_featured' => true, 'image' => 'product_9.jpg'],
            ['name' => 'Men\'s Jogger Pants', 'category' => 'Men', 'price' => 1599, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_10.jpg'],
            ['name' => 'Waistcoat Premium', 'category' => 'Men', 'price' => 2799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_11.jpg'],
            ['name' => 'Men\'s Shawl Collar Coat', 'category' => 'Men', 'price' => 7499, 'sale_price' => 5999, 'is_featured' => true, 'image' => 'product_12.jpg'],
            ['name' => 'Cotton Kurta Set', 'category' => 'Men', 'price' => 2199, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_13.jpg'],
            ['name' => 'Men\'s Casual Shorts', 'category' => 'Men', 'price' => 1099, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_14.jpg'],
            ['name' => 'Hoodie Zip-Up', 'category' => 'Men', 'price' => 2499, 'sale_price' => 1999, 'is_featured' => false, 'image' => 'product_15.jpg'],

            // Product 16-30: Women's Collection
            ['name' => 'Embroidered Lawn Suit', 'category' => 'Women', 'price' => 3999, 'sale_price' => 2999, 'is_featured' => true, 'image' => 'product_16.jpg'],
            ['name' => 'Printed Chiffon Dupatta', 'category' => 'Women', 'price' => 1299, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_17.jpg'],
            ['name' => 'Fancy Party Wear Dress', 'category' => 'Women', 'price' => 6999, 'sale_price' => 5499, 'is_featured' => true, 'image' => 'product_18.jpg'],
            ['name' => 'Casual Kurti', 'category' => 'Women', 'price' => 1499, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_19.jpg'],
            ['name' => 'Digital Print Maxi', 'category' => 'Women', 'price' => 2999, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_20.jpg'],
            ['name' => 'Bridal Lehenga Set', 'category' => 'Women', 'price' => 24999, 'sale_price' => 19999, 'is_featured' => true, 'image' => 'product_21.jpg'],
            ['name' => 'Cotton Palazzo Pants', 'category' => 'Women', 'price' => 1199, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_22.jpg'],
            ['name' => 'Silk Organza Shirt', 'category' => 'Women', 'price' => 3499, 'sale_price' => 2799, 'is_featured' => false, 'image' => 'product_23.jpg'],
            ['name' => 'Floral Printed Frock', 'category' => 'Women', 'price' => 2499, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_24.jpg'],
            ['name' => 'Ethnic Wrap Skirt', 'category' => 'Women', 'price' => 1799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_25.jpg'],
            ['name' => 'Velvet Shawl Embroidered', 'category' => 'Women', 'price' => 4499, 'sale_price' => 3499, 'is_featured' => true, 'image' => 'product_26.jpg'],
            ['name' => 'Linen Trousers Wide Leg', 'category' => 'Women', 'price' => 1699, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_27.jpg'],
            ['name' => 'Formal Office Blazer', 'category' => 'Women', 'price' => 4999, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_28.jpg'],
            ['name' => 'Printed Satin Top', 'category' => 'Women', 'price' => 1299, 'sale_price' => 999, 'is_featured' => false, 'image' => 'product_29.jpg'],
            ['name' => 'Eid Collection Suit 3-Piece', 'category' => 'Women', 'price' => 8999, 'sale_price' => 6999, 'is_featured' => true, 'image' => 'product_30.jpg'],

            // Product 31-45: Kids Collection
            ['name' => 'Boys Kurta Shalwar', 'category' => 'Kids', 'price' => 1299, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_31.jpg'],
            ['name' => 'Girls Frock Embroidered', 'category' => 'Kids', 'price' => 1499, 'sale_price' => 999, 'is_featured' => true, 'image' => 'product_32.jpg'],
            ['name' => 'Kids Denim Set', 'category' => 'Kids', 'price' => 1799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_33.jpg'],
            ['name' => 'Baby Bodysuit Pack', 'category' => 'Kids', 'price' => 999, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_34.jpg'],
            ['name' => 'Boys T-Shirt & Shorts Set', 'category' => 'Kids', 'price' => 1099, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_35.jpg'],
            ['name' => 'Girls Party Dress', 'category' => 'Kids', 'price' => 2499, 'sale_price' => 1999, 'is_featured' => true, 'image' => 'product_36.jpg'],
            ['name' => 'Kids Hoodie Set', 'category' => 'Kids', 'price' => 1599, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_37.jpg'],
            ['name' => 'Toddler Dungarees', 'category' => 'Kids', 'price' => 1299, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_38.jpg'],
            ['name' => 'School Uniform Shirt', 'category' => 'Kids', 'price' => 799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_39.jpg'],
            ['name' => 'Kids Winter Jacket', 'category' => 'Kids', 'price' => 2999, 'sale_price' => 2499, 'is_featured' => false, 'image' => 'product_40.jpg'],
            ['name' => 'Girls Lehenga Choli', 'category' => 'Kids', 'price' => 2199, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_41.jpg'],
            ['name' => 'Boys Formal Suit', 'category' => 'Kids', 'price' => 3499, 'sale_price' => 2799, 'is_featured' => false, 'image' => 'product_42.jpg'],
            ['name' => 'Kids Pajama Set', 'category' => 'Kids', 'price' => 899, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_43.jpg'],
            ['name' => 'Girls Cotton Kurti', 'category' => 'Kids', 'price' => 999, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_44.jpg'],
            ['name' => 'Kids Sweater Knit', 'category' => 'Kids', 'price' => 1399, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_45.jpg'],

            // Product 46-60: Accessories
            ['name' => 'Embroidered Clutch Bag', 'category' => 'Accessories', 'price' => 1499, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_46.jpg'],
            ['name' => 'Hand-Knit Wool Scarf', 'category' => 'Accessories', 'price' => 899, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_47.jpg'],
            ['name' => 'Leather Belt Brown', 'category' => 'Accessories', 'price' => 699, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_48.jpg'],
            ['name' => 'Traditional Cap Topi', 'category' => 'Accessories', 'price' => 499, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_49.jpg'],
            ['name' => 'Silk Hair Scrunchie Set', 'category' => 'Accessories', 'price' => 299, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_50.jpg'],
            ['name' => 'Classic Wristwatch', 'category' => 'Accessories', 'price' => 3999, 'sale_price' => 2999, 'is_featured' => true, 'image' => 'product_51.jpg'],
            ['name' => 'Khussa Traditional Shoes', 'category' => 'Accessories', 'price' => 1799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_52.jpg'],
            ['name' => 'Designer Sunglasses', 'category' => 'Accessories', 'price' => 1299, 'sale_price' => 999, 'is_featured' => false, 'image' => 'product_53.jpg'],
            ['name' => 'Pashmina Shawl', 'category' => 'Accessories', 'price' => 2499, 'sale_price' => null, 'is_featured' => true, 'image' => 'product_54.jpg'],
            ['name' => 'Ladies Handbag Tote', 'category' => 'Accessories', 'price' => 2999, 'sale_price' => 2299, 'is_featured' => false, 'image' => 'product_55.jpg'],
            ['name' => 'Men\'s Wallet Leather', 'category' => 'Accessories', 'price' => 799, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_56.jpg'],
            ['name' => 'Beaded Necklace Set', 'category' => 'Accessories', 'price' => 699, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_57.jpg'],
            ['name' => 'Sports Sneakers White', 'category' => 'Accessories', 'price' => 3499, 'sale_price' => 2799, 'is_featured' => true, 'image' => 'product_58.jpg'],
            ['name' => 'Gym Bag Duffle', 'category' => 'Accessories', 'price' => 1999, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_59.jpg'],
            ['name' => 'Woolen Gloves Pair', 'category' => 'Accessories', 'price' => 399, 'sale_price' => null, 'is_featured' => false, 'image' => 'product_60.jpg'],
        ];

        $descriptions = [
            'Premium quality fabric with comfortable fit. Perfect for everyday wear and special occasions.',
            'Crafted with care using the finest materials. Stylish design meets everyday comfort.',
            'A wardrobe essential. Versatile, comfortable, and beautifully made.',
            'Elegant design with superior stitching. Available in multiple sizes.',
            'Trending fashion for the modern lifestyle. Durable and stylish.',
        ];

        foreach ($products as $i => $product) {
            DB::table('products')->insert([
                'name'        => $product['name'],
                'description' => $descriptions[$i % count($descriptions)],
                'price'       => $product['price'],
                'sale_price'  => $product['sale_price'],
                'category'    => $product['category'],
                'image'       => $product['image'],
                'stock'       => rand(10, 150),
                'is_featured' => $product['is_featured'],
                'sizes'       => json_encode(['S', 'M', 'L', 'XL', 'XXL']),
                'colors'      => json_encode(['Black', 'White', 'Navy', 'Beige']),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}